"""Withdraw one blog article in every language. The drafts stay in the editor."""
import os
import sys

from truckspotting_seo import ORIGIN, PRODUCTS, request_json


def main():
    product, slug = os.environ["BLOG_PRODUCT"], os.environ["BLOG_SLUG"].strip()
    if product not in PRODUCTS:
        raise RuntimeError("Ukendt produkt")
    endpoint = f"{os.getenv('BLOG_ORIGIN', ORIGIN)}/blog/{product}/automation/"
    headers = {"X-Blog-Token": os.environ["BLOG_TOKEN"]}
    cms = request_json(endpoint, headers=headers)
    result = request_json(endpoint, headers=headers, data={
        "action": "unpublish", "week": cms["week"], "mode": cms["mode"], "slug": slug,
    })
    print(f"Trukket tilbage: {result['slug']} ({', '.join(result['languages'])})")


if __name__ == "__main__":
    try:
        main()
    except RuntimeError as error:
        sys.exit(str(error))
