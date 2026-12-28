"""Test the blog writer's checks and retries without network access."""
import sys
import unittest
from pathlib import Path
from unittest.mock import patch

sys.path.insert(0, str(Path(__file__).resolve().parents[1] / "scripts"))
import truckspotting_seo as seo

PRODUCT = seo.PRODUCTS["censorfordeling"]
INVENTORY = [{"slug": "brugt", "titles": {"da": "Brugt titel"}}]


def pair(**changes):
    slug = changes.pop("slug", "ny-artikel")
    return {"slug": slug, "da": {"title": "Ny titel", "description": "Kort.", "body": "ord " * 200, **changes}}


class Checks(unittest.TestCase):
    def test_valid_pair_has_no_problems(self):
        self.assertEqual(seo.pair_problems(pair(), INVENTORY, ("da",)), [])

    def test_each_rule_names_its_reason(self):
        cases = {
            "slug må kun": pair(slug="prøver"),
            "slug er allerede": pair(slug="brugt"),
            "slug er 81 tegn": pair(slug="a" * 81),
            "da.title er allerede": pair(title="Brugt titel"),
            "da.description er 151 tegn": pair(description="x" * 151),
            "da.body er 139 ord": pair(body="ord " * 139),
            "da.body er 551 ord": pair(body="ord " * 551),
            "link eller HTML": pair(body="ord " * 200 + "https://eksempel.dk"),
            "da.body mangler": pair(body=" "),
            "da mangler": {"slug": "ny"},
        }
        for reason, candidate in cases.items():
            with self.subTest(reason):
                problems = seo.pair_problems(candidate, INVENTORY, ("da",))
                self.assertEqual(len(problems), 1, problems)
                self.assertIn(reason, problems[0])

    def test_identical_languages_are_rejected(self):
        same = pair() | {"en": pair()["da"]}
        self.assertEqual(seo.pair_problems(same, INVENTORY, ("da", "en")), ["to sprog har samme tekst"])

    def test_review_only_approves_without_issues(self):
        for answer, approved in (({"approved": True, "issues": []}, True),
                                 ({"approved": True, "issues": ["unsafe"]}, False),
                                 ({"approved": False, "issues": []}, False), ({}, False)):
            with self.subTest(answer), patch.object(seo, "claude_tool", return_value=answer):
                self.assertEqual(seo.review_problems({}, "", pair(), INVENTORY, PRODUCT) == [], approved)


    def test_slug_is_cleaned(self):
        for raw, clean in {"TOPAS-og-Prøver": "topas-og-proever", "næste_år ": "naeste-aar",
                           "idé--liste/": "ide-liste", "ny-artikel": "ny-artikel", "???": ""}.items():
            with self.subTest(raw):
                self.assertEqual(seo.clean_slug(raw), clean)


class Retries(unittest.TestCase):
    def test_danish_slug_does_not_cost_an_attempt(self):
        result, writes = self.create([pair(slug="TOPAS-prøver"), {"approved": True, "issues": []}])
        self.assertEqual(result[1]["slug"], "topas-proever")
        self.assertEqual(len(writes), 1)

    def create(self, answers):
        with patch.object(seo, "claude_tool", side_effect=answers) as claude, patch("builtins.print"):
            try:
                result = seo.create_pair({}, "", PRODUCT["categories"], 2, {}, INVENTORY, PRODUCT, "publish")
            except RuntimeError as error:
                result = error
        writes = [call.args[4] for call in claude.call_args_list if call.args[2] == "article_pair"]
        return result, writes

    def test_reasons_are_fed_back(self):
        result, writes = self.create([pair(description="x" * 151), pair(), {"approved": True, "issues": []}])
        self.assertEqual(result[1], pair())
        self.assertNotIn("rejected_because", writes[0])
        self.assertEqual(writes[1]["rejected_because"], ["da.description er 151 tegn, højst 150"])
        self.assertEqual(writes[0]["category"], writes[1]["category"])

    def test_last_attempt_changes_category(self):
        rejected = {"approved": False, "issues": ["repetition"]}
        result, writes = self.create([pair(), rejected, pair(), rejected, pair(), {"approved": True, "issues": []}])
        self.assertEqual(result[0], PRODUCT["categories"][0])
        self.assertEqual([write["category"][0] for write in writes],
                         ["Spørgsmål og svar", "Spørgsmål og svar", "Planlægning"])

    def test_nothing_is_returned_when_every_attempt_fails(self):
        result, writes = self.create([pair(slug="brugt")] * seo.ATTEMPTS)
        self.assertIsInstance(result, RuntimeError)
        self.assertEqual(len(writes), seo.ATTEMPTS)


if __name__ == "__main__":
    unittest.main()
