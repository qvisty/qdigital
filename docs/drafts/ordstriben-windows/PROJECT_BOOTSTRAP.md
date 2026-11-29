# Ordstriben Windows — project bootstrap v0.1
Dato: 2026-11-29. Ejer har godkendt etablering af et separat Windows-projekt som første pilot for Q Digital Engineering Standard. Dette er overdragelsesmateriale i Q Digital, ikke en aktiv agentinstruks for Q Digital eller Android. Det nye repository er endnu ikke oprettet. Ingen Store-publicering, udgifter, Android-ændringer eller deployment er godkendt.

## 1. Opret projekt
Opret privat repository qvisty/ordstriben-windows, separat fra Android. Kopiér dette dokument til docs/PROJECT_BOOTSTRAP.md og opret README.md, AGENTS.md, docs/PRD.md, docs/INVARIANTS.md, docs/ARCHITECTURE.md, docs/DECISIONS.md, docs/QUALITY_GATES.md og docs/STATUS.md. Referér til den versionslåste [Engineering Standard](https://github.com/qvisty/qdigital/blob/e3464bdd443cd303f25674b79c7bd18d6d5c7758/docs/drafts/engineering-standard/README.md). Anvend dens principper aktivt i det nye projekt, men ændr ikke den fælles standard eller eksisterende Android-agentfiler. Androids funktionsstop fortsætter uændret. Ingen eksisterende Play-tilladelser overføres til Microsoft Store.

## 2. Fælles produktgrundlag
Læs [Android-krav](https://github.com/qvisty/Ordstriben/blob/main/docs/kravspecifikation.md), README, beslutningslog, status, arbejdsproces og licensnoter. Registrér læst commit og platformsspecifikke afvigelser. Fælles vision: Dansk, privat diktering dér, hvor brugeren skriver. Lokal talegenkendelse, ingen backend eller forbrugsbaseret API i grundfunktionen. Tydelig optagelsesindikator, stop og annullering, udskiftelig ASR, robust indsættelse ved markøren, stabil fallback. Ingen garanti for understøttelse af alle programmer. Fælles produktspecifikation skal adskille fælles funktioner fra Windows- og Android-adaptere. Ingen ændring i Android-repo uden særskilt opgave.

## 3. Windows MVP
- Dansk offline tale til tekst, tydelig start/stop og status, lokal efterbehandling.
- Global tastaturgenvej som første robuste aktiveringsvej; undersøg feltbundet knap senere, hvis stabilt og tilladt.
- Indsættelse i aktivt redigerbart felt, med tydelig sikker fallback til preview og brugerinitieret kopiering. Ingen automatisk indsættelse ved ukendt eller ændret mål.
- Mikrofontilladelser, tilgængelig brugerflade med tastatur, skærmlæser og forståelige fejlbeskeder.
- Lokal model med verificeret licens, version og integritet. Modeldistribution dokumenteres og valideres offline efter installation.
- Ingen cloud, betaling, telemetri, automatisk opstart eller nye eksterne tjenester uden særskilt beslutning. Ingen indsamling af dikteringsindhold.
- Microsoft Store er distributionsmål, ikke godkendelse til udgivelse.

## 4. Arkitekturhypotese og tekniske spikes
Foreslå C#/.NET med WPF eller WinUI 3, lokal ASR via sherpa-onnx eller anden licensgodkendt motor, Windows UI Automation til målidentifikation og kontrolleret tekstaflevering, Windows audio API via egnet bibliotek. Valg er foreløbige: sammenlign teknisk egnethed, testbarhed, tilgængelighed, pakning, licenser og vedligeholdelse. Genbrug eksisterende model og tekstregler kun efter licens- og kompatibilitetskontrol. Kontrollér aktuelle officielle Microsoft Store-krav til desktop-apps, MSIX/andre accepterede pakker, distribution af modeller, mikrofon, baggrundsadfærd og privilegier før valg. Ingen antagelse om at UI Automation kan skrive til alle apps, herunder forhøjede processer, adgangskodefelter og beskyttede felter. Ingen omgåelse af OS-sikkerhedsgrænser.
Spikes i rækkefølge: (A) optagelse og bufferafslutning, (B) lokal dansk ASR og latency på Windows x64, (C) hotkey og målrettet aflevering i Notepad, Word, Teams og browser, (D) Store-egnet pakning og tilgængelighed. ARM64 vurderes særskilt. Før produktionskode dokumenteres valg og testresultater.

## 5. Invarianter og håndhævelse
| ID | Krav | Håndhævelse/test |
|---|---|---|
| WIN-001 | Optagelse markeres ikke komplet før sidste buffer er håndteret eller fejl er eksplicit | Typed state machine; test forsinkede callbacks og stop |
| WIN-002 | Ingen lydløst tab af accepteret input | Bevar resultat i session ved indsættelsesfejl; tydelig recovery; retention og annullering respekteres |
| WIN-003 | Ingen indsættelse i forkert eller ukendt mål | Bind session til mål, genvalider fokus før handling; negativ test |
| WIN-004 | Ingen dobbelt aflevering | Session-ID, atomisk overgang og test af retry/samtidighed |
| WIN-005 | Ingen netværksafsendelse af lyd/tekst i offlineflow | Isoleret lokal motor og netværkstest; modeldownload særskilt |
| WIN-006 | Ingen mikrofonoptagelse uden tydelig brugerhandling og synlig status | Tilladelses- og lifecycle-tests |
| WIN-007 | Beskyttede eller ukendte felter må ikke modtage automatisk tekst | Fail closed; sikker preview-fallback |
| WIN-008 | Ingen følsom lyd/tekst i logs | Syntetiske fixtures og redaction-tests |
| WIN-009 | Clipboard må ikke overskrive nyere brugerindhold ved restore | Foretræk direkte aflevering; brugerinitieret kopiering som fallback; test ejerskab |
| WIN-010 | Ingen kritisk regel kan omgås af AI eller UI | Domæneservice håndhæver; negative tests og CI |

Tilstande: Idle → Recording → Stopping → Finalizing → Transcribing → ResultReady → Delivering → Delivered; eksplicit Failed/Cancelled og recovery. Streaming kan foregå tidligere; færdigstatus kræver håndtering af sidste buffer. Talegenkendelsesnøjagtighed kræver separat benchmark. Ingen automatisk permanent lydlagring. Brug integer/session-identiteter, eksplicitte resultater og cancellation, testbare adapters og deterministiske fakes.

## 6. Kvalitet og milepæle
M0: repo, specifikation, risikoregister, beslutningslog, teststrategi og licensoversigt.
M1: tekniske spikes med dokumenteret evidens, valgt stack og Store-egnethed.
M2: vertikal slice: lokal optagelse, stop, ASR, preview og kontrolleret indsættelse. Tests for ugyldige tilstande før integration.
M3: robusthed, privatliv, tilgængelighed, genveje og kompatibilitetsmatrix.
M4: installerbar testpakke og pilotrapport; ingen Store-upload uden særskilt tilladelse.
M5: brugerens 14-dages praktiske prøve og beslutning om release.
Quality gates: build, unit/integration, negative tests, dependency/licens/secrets checks, Windows-device smoke tests og installer-test. Krævede checks/branchbeskyttelse foreslås før aktivering; ingen agent-bypass. Registrér ikke-kørte tests. Mål afsluttende ord, lydsamples, fejlrate, dubletter, forkert mål, p50/p95 latency, CPU/RAM og udviklingsfriktion på dokumenteret hardware. Fastlæg tærskler efter baseline, ikke opdigtede performancekrav. Rapportér platformsspecifikke og generiske erfaringer separat. Ingen automatisk overførsel til Android.

## 7. Agentens første opgave
Når repository er oprettet og denne fil kopieret: læs kilderne og etabler M0. Opret aktive AGENTS.md i det nye projekt med krav om standarden, afgrænset scope, sporbare beslutninger, verificerede tests, risiko og ingen nye udgifter/deployment. Gennemfør M1 inden produktionsimplementering. Arbejd i små commits, log faktiske resultater og blokeringer. Ved usikkerhed om sikkerhed, licens eller autorisation: stop den berørte handling og dokumentér alternativer. Ingen antagelse om at et grønt build alene beviser sikkerhed eller Store-kompatibilitet.

Status ved oprettelse af denne fil: projektgrundlag dokumenteret; nyt repo, kode, build, Windows-tests og Store-certificering ikke gennemført. Arkitektur og Store-krav er endnu ikke verificeret.
