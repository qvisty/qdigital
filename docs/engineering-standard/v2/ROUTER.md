# Gatewayens routing
Læs START_HERE og gældende lokale instrukser først. Klassificér intention, ikke bare repositorytype. Et eksisterende repo kan være reference til et nyt produkt; spørg kun hvis det er uklart.
| Rute | Hvornår | Instruks |
|---|---|---|
| Ny | Nyt produkt/repo | [NEW_PROJECT](prompts/NEW_PROJECT.md) |
| Adoption | Eksisterende projekt uden v2, bruger ønsker indførelse | [EXISTING_PROJECT](prompts/EXISTING_PROJECT.md) |
| Starter | Nyt projekt fra eller med AI Project Starter | [AI_STARTER](prompts/AI_STARTER.md) |
| App | Mobil/desktop/app som tillæg til ny/genstart | [APP_DEVELOPMENT](prompts/APP_DEVELOPMENT.md) |
| Uden Pegasus | Eksplicit fravalg | [WITHOUT_PEGASUS](prompts/WITHOUT_PEGASUS.md) |
| Genstart | Nyt repo baseret på tidligere produkt | [REBOOT_PROJECT](prompts/REBOOT_PROJECT.md) |
| Fortsæt | V2 allerede adopteret | [CONTINUE_PROJECT](prompts/CONTINUE_PROJECT.md) |
| Review | Ønske om vurdering, ikke ændring | [QUALITY_REVIEW](prompts/QUALITY_REVIEW.md) |
| Pegasus | Ønske om eller fagligt grundlag for Pegasus | [PEGASUS_PROJECT](prompts/PEGASUS_PROJECT.md) |
| Uafklaret | Idé eller ukendt situation | [EXPLORE_IDEA](prompts/EXPLORE_IDEA.md) |

Vælg én primær rute (ny/adoption/genstart/fortsæt/review/udforskning) og relevante tillæg (starter/app/Pegasus eller uden Pegasus). Eksplicit fravalg vinder over teknologipræference. Ved konflikt mellem instrukser eller versioner: registrér og afklar, overskriv ikke. Eksisterende godkendt version opgraderes ikke implicit. Review og udforskning er læsende som standard.
Hvis intentionen ikke kan udledes, vis et valgkort med højst tre relevante konkrete alternativer, anbefaling først hvis fagligt begrundet, Andet og kommentar. Ingen kunstig anbefaling når der mangler grundlag; spørg neutralt om mål. Brug ikke alle ruter som et langt spørgeskema. Når intentionen er klar, læs de valgte filer og anvend dem, ikke blot vis deres navne. For nye projekter: undersøg om repo allerede findes, om starter er tilgængelig på main eller kun i PR, og hjælp ejeren med trinkort ved nødvendige praktiske handlinger. Foregiv ikke at en kladde-PR er aktiv.

