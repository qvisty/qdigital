# SEO opfølgning for qdigital.dk

Mappen `design/` udgives ikke på qdigital.dk. Tråden "Følg SEO på qdigital.dk ugentligt" i projektet Q Digital fører filen fra 29. december 2026. Før var det "QD hjemmeside, udgiver til Simply".

Budget: 0 kr. i ekstra drift. SEO Autopilot (qvisty/seo-autopilot) er et andet spor og bygges ikke her.

## Hvad der tjekkes, og hvordan

| Emne | Hvordan | Selv eller Jesper |
|---|---|---|
| Safe Browsing | `transparencyreport.google.com/transparencyreport/api/v3/safebrowsing/status?site=qdigital.dk`. Andet tal i svaret: 1 er rent, 3 er "nogle sider er usikre". Femte felt true betyder social engineering. Svarer Google med en omdirigering til "sorry", er det en midlertidig spærring af mange kald. Prøv igen lidt senere, og skriv ikke målt, hvis svaret udebliver. | Selv |
| Search Console mails | Gmail: `from:sc-noreply@google.com qdigital` | Selv |
| SEO analyse og udgivelse | GitHub Actions, workflows "SEO audit" og "Udgiv til Simply" | Selv |
| Sitemap, canonical, beskrivelser, links | `python3 tests/seo_audit.py` | Selv |
| Webserverens log | Simply MCP, `get-webserver-requests` (gemmer kun cirka 7 dage) | Selv |
| Indeksering, sikkerhedsrapport, effektivitet | Search Console. Ingen adgang herfra | Jesper sender skærmbilleder eller tal |

Gæt aldrig på tal fra Search Console. Spørg efter et skærmbillede.

## Udgangspunkt 28. november 2026

| Nøgletal | Udgangspunkt |
|---|---:|
| Eksterne backlinks i Search Console | 0 |
| Interne links | 7 |
| Indekserede sider | 6 |
| Organiske klik i den viste periode | 3 |
| Eksponeringer for viste søgeord | 52 |
| Fund i SEO analysen | 0 |
| Adresser i sitemap | 10 |

Sammenlign altid samme længde periode, fx 28 dage mod de forrige 28 dage.

## Afventer hos Google

1. Validering af canonical rettelsen, startet 27. november.
2. Indeksering af ordstriben/, ordstriben/privatliv/, ordstriben/test/ og truckspotting/media/. Anmod ikke igen, før der er gået mindst to uger.
3. Gamle www adresser, som skal erstattes af qdigital.dk.

## Sikkerhedsmarkeringen "Vildledende sider"

Holdes adskilt fra den almindelige SEO.

Fundet 28. november 2026:

1. Safe Browsing siger status 3 og social engineering for qdigital.dk og alle stier, sidst opdateret 5. november 2026 kl. 05.29 UTC. www.qdigital.dk har status 1.
2. Markeringen er ældre end testersiden, Truckspotting forslag og behandl siden. Den 4. november var siden kun forsiden, Crowns og api/feedback.php.
3. Der er ingen mail fra Google om sikkerhedsproblemet i Gmail. Kun mails om indeksering.
4. Wayback Machine har intet om qdigital.dk før 25. oktober 2026. Intet tyder på en tidligere ejer.
5. DNS har et wildcard: `*.qdigital.dk` peger på webhotellet, som viser forsiden på enhver underadresse med eget certifikat, fx abc123.qdigital.dk. Det kan misbruges i links som "login-bank.qdigital.dk", som så viser en ægte side. Simply har ingen underdomæner sat op.
6. `*.srv.qdigital.dk` peger på en Tailscale adresse (hjemmeserveren). Den kan ikke nås udefra.
7. Simplys firewall blokerede 1662 af 3321 forespørgsler 21. til 28. november. Det er mest scannere, der leder efter .env filer. Googlebot får 200.
8. Simply sag 862829 er åben og har ikke fundet noget.

Næste skridt:

1. Jesper sender et skærmbillede af Search Console, Sikkerhed og manuelle handlinger, Sikkerhedsproblemer, med detaljerne foldet ud, også eksempler på adresser og datoen for første registrering.
2. Overvej at fjerne wildcard posten `*` i DNS. Kun Jesper må ændre DNS. Behold `www` og `*.srv`.
3. Når årsagen er fundet og rettet, eller alt er tjekket uden fund, skrives anmodningen om gennemgang i Search Console. Teksten skal sige, hvad der er tjekket og rettet.

## Plan

Fast tjek hver tirsdag formiddag (kl. 9.41, planlagt opgave i tråden "Følg SEO på qdigital.dk ugentligt", miljøet Q Digital). Første gang 1. december 2026. Ekstra fokus omkring 12. december (validering) og 29. december (første samlede måling).

Rapport ved hvert tjek:

1. Samlet status, grøn, gul eller rød.
2. Ændringer siden sidst.
3. Nye problemer.
4. Løste problemer.
5. Nøgletal mod udgangspunktet.
6. Anbefalinger i prioriteret rækkefølge.
7. Næste konkrete handling. Kan sessionen selv gøre den, så gør den det.

## Log

| Dato | Status | Kort |
|---|---|---|
| 28. november 2026 | 🔴 sikkerhed, 🟢 teknisk SEO | Plan sat op. Safe Browsing status 3 fra 5. november. Wildcard DNS fundet. |
| 28. november 2026 | 🟡 sikkerhed | Jesper slettede `*` i DNS kl. 01.03. Search Console viser Vildledende sider uden eksempler på adresser ("Ikke relevant"), altså hele domænet. Tekst til anmodning om gennemgang ligger i design/seo/anmodning-om-gennemgang.md. |
| 1. december 2026 | 🟢 sikkerhed, 🟢 teknisk SEO | Safe Browsing siger nu status 1 (intet usikkert) for qdigital.dk og www. Wildcard er væk. Sitemap har 27 adresser, og blog har 6 egne sitemaps. seo_audit.py gav 7 falske fund for blogadresser bag RewriteRule, rettet. Mail 29. november: "Dublet uden kanonisk side valgt af brugeren". Alle adresser i alle sitemaps har nu egen canonical. Workflow "Q Digital Blog SEO" fejlede 30. november, fordi en artikel ikke bestod redaktionel kontrol (andet spor). |
| 4. december 2026 | 🟢 sikkerhed | Search Console viser ikke længere nogen sikkerhedsproblemer. Anmodning om gennemgang blev ikke sendt, fordi markeringen forsvandt af sig selv, efter wildcard posten blev fjernet 28. november. |
| 8. december 2026 | 🟢 sikkerhed, 🟢 teknisk SEO, trafik ikke målt | Safe Browsing status 1. 27 adresser, 0 fund. Alle udgivelser grønne. Rettet 29. december: mailen om 30 klik på 28 dage gjaldt nemregner.dk, ikke qdigital.dk. Simply blokerede 1943 forespørgsler (1709 fra scannere i Google Cloud med falsk Chrome 131, ikke Googlebot). Blog workflow fejlede igen 7. december i indholdsvalideringen (andet spor). |
| 15. december 2026 | 🟢 sikkerhed, 🟢 teknisk SEO | Safe Browsing status 1. 27 adresser, 0 fund. Alle udgivelser grønne. Ingen nye mails fra Search Console om qdigital.dk (en mail om 40 klik gjaldt nemregner.dk). 1796 forespørgsler, kun 298 blokeret. Én 502 på sitemap.xml til bingbot 14. december kl. 02.05, svarer 200 nu. Blog workflow fejlede igen (tredje søndag i træk, andet spor). |
| 22. december 2026 | 🟢 teknisk SEO, 🟡 sikkerhed ikke målt | Safe Browsing svarede ikke for qdigital.dk denne gang, www.qdigital.dk har status 1. 27 adresser, 0 fund. Ingen nye ændringer på main. Ingen nye mails fra Search Console. 2386 forespørgsler, 686 blokeret, én 502. Blog workflow fejlede igen (fjerde søndag i træk). |
| 29. december 2026 | 🟢 teknisk SEO, 🟡 sikkerhed og trafik ikke målt | Første samlede måling venter på skærmbilleder fra Search Console (trinkort lagt ind). Safe Browsing og qdigital.dk kunne ikke hentes, fordi miljøets netværk blokerer dem. 27 adresser, 0 fund lokalt. Alle udgivelser og SEO analyser siden 22. december grønne. Ingen nye mails fra Search Console. 6387 forespørgsler, 2721 blokeret, ingen 5xx. Googlebot hentede 154 gange uden blokering eller fejl. Blog workflow fejlede 28. december kl. 17.55 UTC og gik igennem kl. 18.42 UTC efter rettelse. |
| 29. december 2026, supplement | 🟢 sikkerhed for qdigital.dk, 🟢 siden live | Målt fra miljøet Q Digital, som har netadgang. Safe Browsing status 1 for qdigital.dk. www.qdigital.dk ikke målt, fordi Google afviste kaldene. Alle 110 adresser i de 7 sitemaps svarer 200 med egen canonical, titel og beskrivelse og uden noindex. Median svartid 0,42 sek., langsomste 0,95. http og www sender videre til https://qdigital.dk/ med 301, og ukendte adresser giver 404. Trafik venter stadig på skærmbilleder fra Search Console. Den ugentlige opgave er flyttet til ny tråd. |
