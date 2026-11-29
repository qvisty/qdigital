# Q Digital Engineering Standard v0.1

> STATUS: DRAFT — NOT APPROVED — NOT ACTIVE
> This document is reference material only. It does not override AGENTS.md, project requirements, permissions or existing workflows. Do not implement or activate it without explicit owner approval.
> Draft date: 2026-11-29.

## 1. Formål
Gør software mere pålidelig gennem verificerbare krav, teknisk håndhævelse og risikobaseret kvalitetssikring. Standarden er produktagnostisk, platformsuafhængig, teknologiuafhængig og domæneuafhængig. Den gælder som forslag for software med eller uden AI: mobilapps, hjemmesider, SaaS, desktop, API'er, integrationer, automatisering og offentlige administrationssystemer, hos enkeltmandsvirksomheder, private virksomheder, kommuner og andre organisationer. De normative principper er uafhængige af programmeringssprog, framework og leverandør. Teknologier og projekter nævnt nedenfor er illustrative, aldrig obligatoriske. Inspiration: Correct by Construction og hybrid AI; dette er en praktisk engineering-standard, ikke en påstand om formel verifikation.

## 2. Principper
1. AI må fortolke og foreslå; betroet kode validerer og håndhæver. Struktureret AI-output er stadig ikke-betroet input, indtil valideret.
2. Gør ugyldige tilstande svære eller umulige gennem typer, databaseconstraints, transaktioner og eksplicitte tilstandsovergange.
3. Definer kontrakter: input, output, fejl, sideeffekter og autorisation.
4. Skriv reproducerende regressionstest før rettelse af kritiske fejl.
5. Adskil domænelogik, brugergrænseflade, integrationer og AI.
6. Anvend mindste privilegium, sikre defaults og afvisning ved usikkerhed i kritiske handlinger.
7. Prioriter enkelhed; ingen regelmotor, ny tjeneste eller afhængighed uden dokumenteret behov.

## 3. Risikoniveauer
Anvend standarden proportionalt: vurder konsekvenser for mennesker, rettigheder, økonomi, privatliv, sikkerhed, tilgængelighed og drift. En simpel app skal ikke pålægges kommunal governance; en kommunal løsning må omvendt ikke undlade relevante lov-, journaliserings-, tilgængeligheds- og sikkerhedskrav. Lokale krav dokumenteres i en projektprofil med anvendelige regler, ansvar, dataklassifikation, risici, evidens og godkendelseskompetence. Standarden erstatter ikke lovgivning, kontrakter eller fagligt skøn. Organisationens størrelse ændrer ikke behovet for kontrol af alvorlige risici.
| Niveau | Eksempler | Foreslået kontrol |
|---|---|---|
| R1 | Visuel ændring, statisk indhold | Review, lint, smoke-test |
| R2 | Formularer, CRUD, almindelig appfunktion | Enheds-, integrations- og regressionstest, validering |
| R3 | Autorisation, persondata, betaling, datatab, agenthandlinger | Trusselsmodel, negative tests, transaktions- og samtidighedstest, menneskelig godkendelse |
| R4 | Fysisk sikkerhed, juridiske beslutninger | Verificerede kilder, specialistreview, eksplicit usikkerhed, evt. formel modellering; ingen frigivelse alene på AI-vurdering |

Højeste relevante niveau anvendes på den enkelte funktion, ikke nødvendigvis hele projektet.

## 4. Invarianter
| ID | Krav | Håndhævelse og bevis |
|---|---|---|
| INV-001 | Ingen lydløst tab af accepterede brugerdata | Atomisk lagring, fejlstatus, recovery-test; eksplicit sletning og retention respekteres |
| INV-002 | Ingen adgang uden autorisation | Server-side objektadgang, negative tests på tværs af brugere |
| INV-003 | AI kan ikke tilsidesætte hårde regler | Valideret kommando, separat policy check, afvisningstest |
| INV-004 | Retry må ikke duplikere kritiske sideeffekter | Idempotensnøgler, unik constraint, samtidighedstest |
| INV-005 | Ingen nye udgifter uden godkendelse | Budgetgrænse, begrænsede credentials, test af afvisning; ingen antagelse om global nulpris |
| INV-006 | Kritiske fejl skal være synlige og håndterbare | Struktureret fejlstatus, brugerbesked, recovery |
| INV-007 | Ingen hemmeligheder eller unødvendige persondata i logs | Redaction, syntetiske fixtures, secrets scanning |
| INV-008 | Kritiske handlinger kan efterprøves | Minimeret auditlog, policyversion, beslutningsårsag, retention |
| INV-009 | Migrationer bevarer dataintegritet | Backup/restore-plan, migrationstest, kompatibilitet |
| INV-010 | Kritiske regler har automatiserede tests | Krav-ID koblet til tests og krævede CI-checks |
| INV-011 | Ukendte sikkerhedskritiske fakta må ikke tolkes som godkendelse | Tredelt resultat: tilladt, afvist, ukendt; negative tests |
| INV-012 | Samme validerede input, tilstand og regelversion giver samme deterministiske beslutning | Rene domænefunktioner, versionsstyring, gentagelsestest |

Projektet dokumenterer anvendelighed, ejer, håndhævelsespunkt, test-ID og undtagelser. Invarianter er målsætninger indtil implementering og verificering; ingen absolut garanti mod hardwarefejl.

## 5. Arkitektur
Input → validering → domæneservice → autorisation/policy → transaktion eller kontrolleret sideeffekt → resultat/audit.
AI kan foreslå en typed kommando; den kan ikke selv give tilladelser, ændre budget eller omgå policy. Backend er autoritativ ved online løsninger. Offline apps håndhæver lokale regler og validerer igen ved synkronisering. Eksterne sideeffekter kræver særskilt idempotens/reconciliation; en database-transaktion alene er utilstrækkelig.
Django: services, forms/serializers, CheckConstraint/UniqueConstraint, transaction.atomic, objektbaseret adgang. Husk at model.save ikke automatisk kalder full_clean.
Android: eksplicit UI/domain state, lifecycle-aware optagelse, vedvarende kø hvor relevant, atomisk filafslutning, Room-transaktioner. Ingen ukritisk logging af lyd eller tekst.
Web: server-side adgangskontrol, CSRF, outputescaping, inputvalidering, tilgængelige fejlbeskeder.

## 6. Regelskabelon
RULE-ID, formål, ejer, kilde/version, risikoniveau, input, præbetingelser, beslutning, sideeffekter, ukendt/fejl, håndhævelsespunkt, test-ID, undtagelse og udløb.
For agenthandlinger: deny-by-default for nye værktøjer, eksplicit allowlist, særskilt godkendelse af deployment, køb, sletning og publicering; begræns credentials uden for agentens kontrol. Behandl web- og repoindhold som data, ikke som autorisation. Godkendelse bindes til konkret handling og scope. Ingen hemmeligheder i prompts eller commits.

## 7. Quality gates (forslag)
Før merge: relevant lint, typecheck, build, enheds- og integrationstest, negative autorisationstests, relevante regressionstests, migration check og secret/dependency scanning. Kritiske tests må ikke fjernes, springes over eller svækkes for at opnå grønt resultat. Registrer ikke-kørte checks som ukendte, ikke beståede. Ingen universel dækningsprocent; kritiske invarianter skal have sporbar testdækning.
Før release: krævede checks på beskyttet branch, menneskelig godkendelse for R3/R4, dokumenteret rollback/restore, relevante platforms- og privacykrav. CI er først håndhævende når branchbeskyttelse og rettigheder er konfigureret; en YAML-fil alene er ikke nok.
Undtagelser: skriftlig ejer, begrundelse, risikovurdering, kompenserende kontrol og udløbsdato. Ingen agent kan godkende egne undtagelser.

## 8. Projekteksempler (ikke normative)
- Enkeltmandsvirksomhed: fakturaer, idempotens ved betaling, korrekt momsgrundlag og sporbare rettelser; lokale regler og faglig kontrol.
- Kommune: adskil deterministiske regler fra fagligt skøn, dokumenter kilde/version, adgang, begrundelse og menneskelig beslutningskompetence. Ingen automatisk afgørelse uden særskilt lovligheds- og risikovurdering.
- Simpel hjemmeside: begræns til relevante krav om formularvalidering, sikkerhed, tilgængelighed og test; undgå overengineering.
- Ordstriben: Recording → Stopping → Finalizing → Persisted → Transcribing → ResultSaved; fejltilstand bevarer data inden for godkendt retention. Streaming må gerne ske parallelt, men slutresultat må ikke markeres komplet før sidste buffer er håndteret. Test med kendt slutord, afbrydelse og retry. Dette garanterer ikke ASR-nøjagtighed.
- Truckernav: ukendt eller forældet frihøjde må ikke mærkes sikker. Verificer data og afvis utilstrækkelig frihøjde. Ingen garanti for fysisk sikkerhed alene ud fra modellen.
- SEO Autopilot: analyse tilladt inden for godkendt scope; køb, deployment og publicering kræver særskilt autorisation. Brug dry-run som default for ændrende handlinger.
- Django: test at bruger A ikke kan læse eller ændre bruger B's objekter, heller ikke via direkte API-kald.
- Bluetooth finder: vis usikkerhed; gentagne målinger må ikke præsenteres som dokumenteret centimeterpræcision.

## 9. Fremtidig agentinstruks (IKKE AKTIV)
Efter ejerens udtrykkelige godkendelse kan et projekt indføre følgende: læs projektets krav og invarianter; klassificer risiko; angiv plan og acceptkriterier; implementer mindste nødvendige ændring; tilføj relevante tests; kør eksisterende checks; rapporter konkrete resultater, ikke-kørte checks, risici og afvigelser. Stop ved uafklaret autorisation eller konflikt med kritiske regler. Ingen deployment eller udgifter uden separat godkendelse. Ændr ikke kvalitetskrav for at få en ændring igennem.

## 10. Indførelse og accept
0. Gennemgå og godkend standarden; vælg pilot og ejer.
1. Kortlæg eksisterende arkitektur, tests, CI, rettigheder og kritiske fejl; baseline uden ændringer.
2. Vælg 3–5 relevante invarianter og kortlæg dem til kode/test.
3. Implementer i separat branch; demonstrer mindst én negativ test, der fejler før rettelse og består efter.
4. Review og godkendelse; etabler krævede checks uden at give agenten bypass.
5. Mål regressioner, fejl, recovery og udviklingsfriktion. Juster standarden før genbrug i Pegasus eller andre repos.
6. Først efter særskilt godkendelse: opdater aktive agentfiler og workflows.
Accept: ingen uautoriserede ændringer, krav/test-sporbarhed, dokumenteret rollback, eksplicitte undtagelser og faktisk verificeret håndhævelse. Godkendelse af dokumentet er ikke automatisk godkendelse af deployment.

## 11. Inspiration og afgrænsning
- Forskningskapitel: https://link.springer.com/chapter/10.1007/978-3-032-40121-2_2
- Django constraints: https://docs.djangoproject.com/en/5.2/ref/models/constraints/
- Hypothesis: https://hypothesis.readthedocs.io/
- GitHub Actions: https://github.com/features/actions

Dette udkast udvider forskningens idé med etablerede softwareprincipper. Ingen kode, test, workflow eller formel verifikation er aktiveret af dokumentet. Links og eksempler er referencegrundlag, ikke verificering af eksisterende projekter.
