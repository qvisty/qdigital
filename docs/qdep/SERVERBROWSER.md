# Serverens Chrome browser i QDEP

Denne vejledning er en fast del af QDEP. Den hører ikke til QDES. Har et projekt adopteret QDEP, så brug den, uden at jeg skal indsætte den i sessionen. Den giver ingen nye tilladelser.

**Hvornår:** brug min faste Chrome browser på min hjemmeserver, når en opgave skal udføres på en hjemmeside i min browser, fx fordi den kræver mit login, eller når jeg beder om det. Brug den ikke, når du kan løse opgaven med en connector, et API eller almindelig websøgning.

## Sådan finder du den

1. Brug værktøjerne til Claude in Chrome (`mcp__claude-in-chrome__*`). Hent dem med ToolSearch, hvis de ikke er indlæst.
2. Hent listen over forbundne browsere med `list_connected_browsers`.
3. Vælg den med platformen Linux med `select_browser`. Det er mit faste valg, så du skal ikke spørge, hvilken browser du skal bruge.
4. Brug ikke min bærbare, som står med Windows.
5. Kan du ikke se Linux browseren, er der flere med Linux, eller har du ikke værktøjerne, så stop og sig det til mig.

## Regler

1. Arbejd i en ny fane, og luk den, når du er færdig. Rør ikke andre faner. Andre sessioner kan bruge browseren samtidig.
2. Kræver en side login, kode på SMS eller CAPTCHA, så stop og bed mig om at gøre det selv på browserens egen side på hjemmeserveren (kræver Tailscale). Fortsæt, når jeg skriver, at det er gjort.
3. Bed mig aldrig om at skrive adgangskoder i chatten.
4. Spørg mig, før du køber, sender, sletter eller offentliggør noget.
5. Browseren kan ikke åbne mine egne sider på hjemmeserveren eller mit hjemmenet.

Adressen på browserens side står ikke her, fordi dette repository er offentligt. Den står i mit private repo qvisty/Dinero_MCP i `playbook/serverbrowser.md`. Har du adgang til det, så giv mig linket, når jeg skal logge ind. Ellers bed mig åbne siden selv.

## Skill: serverbrowser

Ejeren har skillen `serverbrowser` på sin Claude konto. Den rummer de vigtigste regler og henter resten her. Denne fil er kilden. Ret reglerne her først. Kopiér denne prompt til en session:

```text
Brug skillen serverbrowser.

Opgaven: [skriv her, hvad der skal gøres]
```

## Tekst til en session uden QDEP og uden skillen

```text
Brug min faste Chrome browser på min hjemmeserver til denne opgave.

Læs og følg https://raw.githubusercontent.com/qvisty/qdigital/main/docs/qdep/SERVERBROWSER.md

Opgaven: [skriv her, hvad der skal gøres]
```
