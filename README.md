# Q Digital

**QDEP er min personlige udviklingsprofil; QDES er den åbne, fælles udviklingsstandard for alle.**

**QDEX** er samlebetegnelsen for QDES og QDEP.

## Start her: QDEP og QDES

**[Åbn din Q Digital Engineering Profile (QDEP)](docs/qdep/START_HERE.md)**

Kopiér denne prompt til Codex, Claude Code eller en anden udviklingsagent:

```text
Jeg vil anvende QDEP.

Læs https://github.com/qvisty/qdigital/blob/main/docs/qdep/START_HERE.md

Hjælp mig i gang.
```

QDEP kvalificerer den offentlige QDES med Q Digitals egne værktøjer og præferencer. Andre udviklere kan bruge [den selvstændige offentlige QDES](https://github.com/qvisty/qdes) uden private afhængigheder.

[QDEP-profil](docs/qdep/README.md) · [Offentlig QDES Gateway](https://github.com/qvisty/qdes/blob/main/START_HERE.md) · [AI Project Starter](https://github.com/qvisty/ai-project-starter) (privat)

### Trinkort

Kopiér hele teksten til en session. Den virker også uden skillen:

```text
Brug trinkort til denne
opgave. Har du skillen
trinkort, så brug den.

Hvornår: når jeg selv skal
udføre praktiske trin i en
brugerflade. Ikke til svar,
valg eller arbejde, du selv
kan udføre.

Trinkort er en side med
store kort, som jeg swiper
igennem. Hvert kort har én
handling. Siden er et
artefakt på claude.ai.

Læs hele vejledningen først.
Der står, hvordan siden
udgives, og hvilket format
kortene har:
https://raw.githubusercontent.com/qvisty/qdigital/main/docs/qdep/TRINKORT.md

Kilden til siden:
https://raw.githubusercontent.com/qvisty/qdigital/main/design/trin-for-trin/trin-for-trin.html

Regler:
1. Har sessionen et
   trinkort, så genbrug det.
   Ellers lav dit eget.
2. Er en vejledning i gang,
   så spørg mig, før du
   erstatter den.
3. Ét kort er én handling.
   Hellere ti korte kort end
   tre lange.
4. Brug skærmens egne ord.
   Gæt aldrig på navne på
   knapper.
5. Første kort åbner den
   rigtige side. Giv et
   direkte link, hver gang
   jeg skal åbne eller hente
   noget.
6. Tekst, jeg skal kopiere,
   får en kopiér knap.
7. Skriv aldrig
   adgangskoder, koder,
   nøgler eller følsomme
   data på et kort.
8. Sidste kort tjekker, at
   det lykkedes.
9. Send mig linket, når
   kortene er klar. Ryd op,
   når jeg er færdig.
10. Kan du ikke lave
    trinkort, så giv mig ét
    trin ad gangen i
    chatten.
11. Skriv kort på dansk uden
    tankestreger.

Opgaven: [skriv her]
```

Kilden er [vejledningen til trinkort](docs/qdep/TRINKORT.md). Ret reglerne dér først. Kortene ligger i [design/trin-for-trin](design/trin-for-trin).

### Serverens Chrome browser

Kopiér hele teksten til en session. Den virker også uden skillen:

```text
Brug min faste Chrome
browser på min hjemmeserver
til denne opgave. Har du
skillen serverbrowser, så
brug den.

Sådan finder du den:
1. Brug værktøjerne til
   Claude in Chrome.
2. Hent listen over
   forbundne browsere.
3. Vælg den med platformen
   Linux. Det er mit faste
   valg, så spørg ikke.
4. Brug ikke min bærbare,
   som står med Windows.
5. Kan du ikke se Linux
   browseren, er der flere,
   eller mangler du
   værktøjerne, så stop og
   sig det til mig.

Regler:
1. Arbejd i en ny fane, og
   luk den, når du er
   færdig. Rør ikke andre
   faner.
2. Kræver en side login,
   kode på SMS eller
   CAPTCHA, så stop og bed
   mig om at gøre det selv
   på browserens egen side
   (kræver Tailscale).
   Fortsæt, når jeg skriver,
   at det er gjort.
3. Bed mig aldrig om at
   skrive adgangskoder i
   chatten.
4. Spørg mig, før du køber,
   sender, sletter eller
   offentliggør noget.
5. Browseren kan ikke åbne
   mine egne sider på
   hjemmeserveren eller mit
   hjemmenet.

Opgaven: [skriv her]
```

Kilden er [vejledningen til serverens browser](docs/qdep/SERVERBROWSER.md). Ret reglerne dér først.

### Alle tre på én gang

Kopiér hele teksten, når du vil have QDEP, trinkort og serverbrowser med:

```text
Jeg vil anvende QDEP.

Læs
https://github.com/qvisty/qdigital/blob/main/docs/qdep/START_HERE.md

DEL 1: TRINKORT
Har du skillen trinkort, så
brug den.

Hvornår: når jeg selv skal
udføre praktiske trin i en
brugerflade. Ikke til svar,
valg eller arbejde, du selv
kan udføre.

Trinkort er en side med
store kort, som jeg swiper
igennem. Hvert kort har én
handling. Siden er et
artefakt på claude.ai.

Læs hele vejledningen først.
Der står, hvordan siden
udgives, og hvilket format
kortene har:
https://raw.githubusercontent.com/qvisty/qdigital/main/docs/qdep/TRINKORT.md

Kilden til siden:
https://raw.githubusercontent.com/qvisty/qdigital/main/design/trin-for-trin/trin-for-trin.html

Regler:
1. Har sessionen et
   trinkort, så genbrug det.
   Ellers lav dit eget.
2. Er en vejledning i gang,
   så spørg mig, før du
   erstatter den.
3. Ét kort er én handling.
   Hellere ti korte kort end
   tre lange.
4. Brug skærmens egne ord.
   Gæt aldrig på navne på
   knapper.
5. Første kort åbner den
   rigtige side. Giv et
   direkte link, hver gang
   jeg skal åbne eller hente
   noget.
6. Tekst, jeg skal kopiere,
   får en kopiér knap.
7. Skriv aldrig
   adgangskoder, koder,
   nøgler eller følsomme
   data på et kort.
8. Sidste kort tjekker, at
   det lykkedes.
9. Send mig linket, når
   kortene er klar. Ryd op,
   når jeg er færdig.
10. Kan du ikke lave
    trinkort, så giv mig ét
    trin ad gangen i
    chatten.
11. Skriv kort på dansk uden
    tankestreger.

DEL 2: SERVERENS BROWSER
Brug min faste Chrome
browser på min hjemmeserver,
når noget skal gøres på en
hjemmeside i min browser.
Brug den ikke, når en
connector, et API eller
websøgning er nok. Har du
skillen serverbrowser, så
brug den.

Sådan finder du den:
1. Brug værktøjerne til
   Claude in Chrome.
2. Hent listen over
   forbundne browsere.
3. Vælg den med platformen
   Linux. Det er mit faste
   valg, så spørg ikke.
4. Brug ikke min bærbare,
   som står med Windows.
5. Kan du ikke se Linux
   browseren, er der flere,
   eller mangler du
   værktøjerne, så stop og
   sig det til mig.

Regler:
1. Arbejd i en ny fane, og
   luk den, når du er
   færdig. Rør ikke andre
   faner.
2. Kræver en side login,
   kode på SMS eller
   CAPTCHA, så stop og bed
   mig om at gøre det selv
   på browserens egen side
   (kræver Tailscale).
   Fortsæt, når jeg skriver,
   at det er gjort.
3. Bed mig aldrig om at
   skrive adgangskoder i
   chatten.
4. Spørg mig, før du køber,
   sender, sletter eller
   offentliggør noget.
5. Browseren kan ikke åbne
   mine egne sider på
   hjemmeserveren eller mit
   hjemmenet.

Opgaven: [skriv her]
```

## Hjemmesiden

Firmaets hjemmeside på https://qdigital.dk/ med engelsk version på /en/.

Siden er ren HTML og CSS uden byggetrin. Den udgives kun til Simply. GitHub Pages er slået fra.

## Udgivelse til Simply

Hver gang main ændres, sender `.github/workflows/deploy.yml` filerne til Simply.com over FTPS, i mappen `public_html/`.

Det kræver tre hemmeligheder under Settings, Secrets and variables, Actions:

1. `FTP_SERVER`
2. `FTP_USERNAME`
3. `FTP_PASSWORD`

Mangler de, springes udgivelsen over uden fejl.

## Logo og design

Mappen `design/` bliver ikke sendt til Simply og er ikke linket fra siden.

1. `design/logo/q-digital.svg` er det valgte logo til lys baggrund.
2. `design/logo/q-digital-moerk-baggrund.svg` er til mørk baggrund.
3. `design/logo/q-digital-hvid.svg` er helt hvidt, til farvede flader.
4. `design/logo/q-digital-animeret.svg` er logoet, hvor Q popper frem og resten glider ind.
5. `design/logo/ikon.svg` er ikonet, som også bruges som favicon.
6. `design/logoforslag.html` viser alle de forslag, der blev overvejet, også animeret.

Logofilerne er tegnet som stier med skriften Inter, så de ser ens ud overalt uden skrifttyper.

## Regler for indhold

Læg aldrig CPR, fuld adresse, telefonnummer, kontonumre, kortnumre eller adgangskoder på siden eller i repoet.

## Truckspotting forslag

`truckspotting/forslag/index.php` tager imod forslag til Truckspottings katalog fra appen. Den er kopieret uændret fra repoet qvisty/Truckspotting, mappen `server/`.

1. Forslagene gemmes i `truckspotting-data/forslag.csv` ved siden af `public_html`, så de ikke kan ses fra nettet.
2. Udgivelsen skriver `truckspotting-data/config.php` med postkassen noreply@qdigital.dk og hemmeligheden `FEEDBACK_SMTP_PASSWORD`. Så sendes hvert forslag som mail til kontakt@qdigital.dk.
3. `truckspotting/forslag/behandl/` er siden, hvor forslag markeres som tilføjet eller afvist. Adgangskoden ligger som hash i hemmeligheden `TRUCKSPOTTING_ADMIN_HASH`, og udgivelsen skriver den i `config.php` som `admin_hash`. Siden viser selv hashen første gang, før hemmeligheden findes. Ret ikke `config.php` på webhotellet i hånden, for udgivelsen kan skrive den igen.
4. Siden har også en JSON adgang, som kræver en nøgle i headeren `X-Api-Key`. Kun hashen af nøglen ligger i hemmeligheden `TRUCKSPOTTING_API_HASH`, og udgivelsen skriver den i `config.php` som `api_hash`. Nøglen laves på siden under "Nøgle til Claude".
5. `truckspotting/venner/index.php` er modtageren til vennekoder i Truckspotting, kopieret uændret fra qvisty/Truckspotting `server/venner/`. Udgivelsen opretter `truckspotting-data/venner/` uden for `public_html`. Scriptet laver selv `salt.txt` dér første gang.

## Ordstriben log

`ordstriben/log/index.php` tager imod en teknisk log fra Ordstribens testversioner, når brugeren selv har slået det til i appen. Loggen har kun pakkenavne og tekniske udfald, aldrig tekst fra felter eller lyd.

1. `POST` med JSON `{"install","version","lines"}` gemmer i `ordstriben-data/log/` uden for `public_html`, én fil pr. install id. Højst 64 KB, 500 linjer og 300 tegn pr. linje. Linjerne skal have formen `ÅÅÅÅ-MM-DD tt:mm:ss|EVENT|...`. Svar 204.
2. `DELETE ?install=<uuid>` sletter alt for det install id. Svar 204.
3. `GET ?since=<ISO tid>` kræver headeren `X-Api-Key`. Kun sha256 af nøglen ligger i hemmeligheden `ORDSTRIBEN_LOG_API_HASH`, og udgivelsen skriver den i `ordstriben-data/config.php`.
4. Data ældre end 30 dage slettes. Grænser pr. afsender tælles med en saltet hash, og IP adresser gemmes aldrig. Findes filen `ordstriben-data/log/lukket`, svarer alle kald 503.
5. `tests/ordstriben-log.sh` tester det hele lokalt med PHP. Kør den før hver ændring.

## SEO

qdigital.dk har `robots.txt`, `sitemap.xml`, `llms.txt`, `og-image.png` (1200 x 630), `logo-512.png`, `404.html` og `.htaccess`, som sender www videre til adressen uden www og `index.html` til mappen. Tilføjes en ny offentlig side, så skal den også i `sitemap.xml` og gerne i `llms.txt`. Lukkede adresser som modtagere til apps står under Disallow i `robots.txt`. Google Search Console er bekræftet med filen `google4100578d9f47f678.html`, som ikke må slettes.

### Tjekliste, når et andet produkt går live

Noteret 25. november 2026. Ret disse ting, når produktet er færdigt og udgives:

1. **censorfordeling.dk**: canonical og `og:image` peger på `staging.censorfordeling.dk`. De skal pege på `censorfordeling.dk`. Der mangler `sitemap.xml` og strukturerede data, og beskrivelsen er kort.
2. **mitcv.com**: siden sender videre til `www.mitcv.com`, men canonical og sitemap bruger `mitcv.com` uden www. Vælg én adresse alle steder. `og:image` mangler, og `/llms.txt` giver en almindelig side med `lang="llms.txt"` i stedet for en 404 eller en rigtig fil.
3. **Rattid**: der mangler canonical og `sitemap.xml`, og `og:image` er et lånt pegasus billede fra Wikimedia. Vælg den endelige adresse, fx rattid.mitcv.com eller et eget domæne.
4. For alle: tilføj domænet i Google Search Console og Bing Webmaster Tools, send sitemap ind, og tillad AI crawlere i `robots.txt` på de offentlige sider.

## Trin for trin

Trinkort er kortbunken til vejledninger trin for trin. Hver session har sit eget. Denne sessions ligger på https://claude.ai/artifact/Vv4xmeeLDoqvnjLh5jk8BT. Kilde og vejledning til andre sessioner står i `design/trin-for-trin/README.md`. Jesper vil gerne have vejledninger i den form.

## Ordstriben statistik

`ordstriben/stats/index.php` tager imod brugsstatistik fra Ordstriben, når brugeren selv har sagt ja. Kun tal: ingen tekst, ingen lyd og ingen navne på apps.

1. `POST` med JSON `{"user","version","events"}` gemmer i `ordstriben-data/stats/` uden for `public_html`, én fil pr. bruger id. Højst 64 KB og 500 hændelser pr. kald. Hver hændelse har præcis felterne `t`, `kind`, `lang`, `engine`, `ok`, `error`, `audio_ms`, `wait_ms`, `words`, `chars`, `mode` og `fallback`. Det valgfrie felt `count` (1 til 10000) siger, hvor mange dikteringer én linje dækker, fx en samlet linje pr. dag fra historikken før samtykket. Historik har `wait_ms` 0 og tæller ikke med i ventetiden. Den samme hændelse tæller kun én gang. Svar 204.
2. `DELETE ?user=<uuid>` sletter alt for det bruger id. Svar 204.
3. `GET ?summary` giver tallene til dashboardet `ordstriben/tal/`: totaler og gennemsnit pr. bruger, rundet ned til to betydende cifre, samt rater og andele. Antallet af brugere gives aldrig ud. Et tal med færre end 5 brugere bag gives som null. Tallene regnes højst hvert 5. minut.
4. `GET` med headeren `X-Api-Key` giver de rå data. Det er samme nøgle som loggen, `ORDSTRIBEN_LOG_API_HASH`.
5. Data ældre end 13 måneder slettes. IP adresser gemmes aldrig. Findes filen `ordstriben-data/stats/lukket`, svarer alle kald 503.
6. `tests/ordstriben-stats.sh` tester det hele lokalt med PHP.

## Q Digital Blog

Bloggen ligger på `/blog/` og `/blog/en/`. Truckspotting udgives på dansk og
engelsk. Pocket SSH udgives på dansk, engelsk, tysk, fransk, spansk og
brasiliansk portugisisk. Crowns udgives på dansk og engelsk. Nem Beregner,
Censorfordeling og Ordstriben udgives på dansk. De tidligere
Truckspotting-adresser viderestiller.

### Redigér en artikel

1. Åbn [Truckspotting-redaktionen](https://qdigital.dk/blog/truckspotting/redaktion/)
   eller [Pocket SSH-redaktionen](https://qdigital.dk/blog/pocketssh/redaktion/).
   Du kan også åbne `/blog/<produkt>/redaktion/` med `nemregner`, `crowns`,
   `censorfordeling` eller `ordstriben` som produkt. Log ind med samme
   adgangskode som til Truckspottings katalogforslag.
2. Vælg artiklen og dens sprog i oversigten, eller tryk **Ny artikel**.
   Brug samme URL-navn på tværs af sprogversioner. Skriv brødteksten som
   almindelig tekst med en tom linje mellem afsnit.
3. Brug **Forhåndsvis** til at se teksten. **Gem kladde** gemmer ændringerne
   privat. **Udgiv** gør dem synlige med det samme, og **Træk tilbage**
   fjerner den udgivne sprogversion fra bloggen. Vælg **Afvis kladde**
   for en kladde, der skal springes over.

### Sådan er CMS'et bygget

Q Digitals CMS er specialbygget i PHP og kører på Simply.com. Det bruger JSON
som indholdslager og har ingen afhængighed af Django, WordPress eller en
separat database.

- [Blog og sitemaps](blog/index.php) viser det udgivne indhold direkte på Simply.
- [Redaktionen](blog/redaktion/index.php) gemmer kladder og udgivne versioner
  uden et nyt build eller deployment.
- [GitHub Actions](.github/workflows/truckspotting-seo.yml) kører
  [Python-jobbet](scripts/truckspotting_seo.py), som bruger Search Console
  og Claude og afleverer artikler gennem [bloggens API](blog/automation/index.php).

De faktiske artikler ligger på Simply uden for `public_html` i
`truckspotting-data/blog/articles.json` for Truckspotting og i `truckspotting-data/<produkt>-blog/articles.json`
for de øvrige produkter. Tag backup af filerne på Simply. En kopi af repoet indeholder selve CMS-koden.

### Automatisk udgivelse

**Q Digital Blog SEO** kører mandag kl. 07.23 UTC og kan startes manuelt i
Actions. Jobbet læser Google Search Console, indsender hvert produkts sitemap
første gang og følger indekseringen. Claude skriver højst ét nyt emne pr.
produkt pr. uge på alle produktets blogsprog. Hvert produkt har sin egen
rotation af funktionsspotlights, guides og andre relevante emner.

Automatisk udgivelse er standard og kræver særskilt redaktionel kontrol
med Claude. Ugens automatisk oprettede kladde kan udgives ved samme kontrol,
hvis ingen sprogversion er afvist eller tidligere udgivet. Sæt Actions-variablen
`TRUCKSPOTTING_BLOG_MODE` til `draft` og kør **Udgiv til Simply** for i
stedet at kræve manuel godkendelse for begge produkter. Udgivelse opdaterer
sider og sitemaps direkte på Simply.

### Adgang

- `GSC_SERVICE_ACCOUNT_JSON` er JSON-nøglen til en Google Cloud-servicekonto
  med Search Console API aktiveret og Fuld adgang til ejendommen.
  Standard er `sc-domain:qdigital.dk`. Variablen `GSC_PROPERTY` kan ændre den.
- `ANTHROPIC_API_KEY` er en Anthropic API-nøgle. Standardmodellen er
  Claude Haiku 4.5. Variablen `TRUCKSPOTTING_CLAUDE_MODEL` kan ændre modellen.
- `TRUCKSPOTTING_BLOG_TOKEN` er en tilfældig nøgle på mindst 32 tegn.
  Simply-deployment gemmer kun dens SHA-256-hash uden for webroden.
- `TRUCKSPOTTING_ADMIN_HASH` er den eksisterende adgang til redaktionen.
