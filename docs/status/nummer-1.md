# Vägen till nummer 1: status per paket

Målet beskrivs i uppdraget "nummer 1 för svenska småföretag med personal". Varje paket redovisas med bevis.
Inget räknas som klart utan ett test, en CI-körning, en fixtur eller ett körningsprotokoll från en testtjänst.
Mänskliga beslut finns i [manskliga-beslut.md](manskliga-beslut.md).

## Prioriterad ordning (ägaren 2026-11-08)

Arbetet tas i den här ordningen. Ingenting längre ner börjar innan det ovanför är klart, om inte ägaren säger något annat. Nya önskemål läggs sist, inte före.

1. **Spec nummer-1, S1** (klar): S1-P4, S1-P9, S1-P10, S1-P12 och S1-P14 klara (S1-P14 sammanslagen i b9ac3dab; samma rättning av sammanslagningen `voucher_rows × vouchers` i LedgerReconciliation, ClosingChecklist, DeferredTaxProposal och YearResult byggs 2026-11-28). S1-P13 (större aktiebolag) läggs utanför S1 enligt beslut S1-H1.
2. **Aktiebok och styrelserum** (ADR-070, `aktiebok-och-styrelserum`).
3. **Körjournal och kvitto i mobilen** (`korjournal-och-kvitto-i-mobilen`).
4. **Recept och svinn** för restaurang (`recept-och-svinn`).
5. **Arbetsorder och ÄTA** för hantverkare (`arbetsorder-och-ata`).
6. **Kundportal** (`kundportal`).
7. **Flytt från fler program** (`flytt-fran-fler-program`).
8. **Prova utan att registrera** (`prova-utan-att-registrera`).
9. **Statussida och säkerhet** (`statussida-och-sakerhet`).
10. **Egna moduler** (`egna-moduler`), med en ADR om säkerheten först.
11. **Tillverkning, inköpsordrar och kundorder** (ADR-071), direkt efter S1 enligt ägaren 2026-11-09, i den här ordningen: L1 Trä- och möbelavtalet (`tra-och-mobelavtalet`), lönereglerna för 2027 och en inläsningsmall för lönedata från andra program; M1 enheter på artiklar (§12); M2 stycklistor med arbetssteg och kalkyl på offert och order (§3–§4, §6); M3 inköpsorder och inköpsförslag (§2, §5); M4 tillverkningsorder med färdigvarulager (§8); M5 verkstadsterminal, avvikelser och efterkalkyl (§7); M6 planeringskalender (§13); M7 storskärm i verkstaden (`storskarm-verkstad`); därefter branschsidan "Tillverkande företag". M1–M4 ska vara klara i mitten av januari 2027, M5–M7 i februari.
12. **NONOX SaaS: återkommande intäkter och nyckeltal** (ADR-080): MRR, ARR, MRR-förändring (ny, utökning, minskning, förlorad), churn per kund och per intäkt, net revenue retention, kohorter, ARPA och livstidsvärde, byggt på avtalsfakturering, avtalsregistret och bokföringen. Plus stöd för Stripe i NONOX Connect (import av prenumerationer, fakturor och utbetalningar).
13. **Datum för version 1.0** (ägaren 2026-11-09): rätta kvarvarande "1 januari 2027" till 1 februari 2027 (ADR-038, en äldre ändringsloggpost); görs i samma push som S1-P9.
14. **Aktuella bilder i manualen** (ägaren 2026-11-09): gå igenom manualens skärmbilder mot dagens skärmar och ta om de som är inaktuella, först Företagsguiden. Skärmbilderna tas från demodata i en ny `nonox_demo_*`-databas.
15. **Onboarding efter godkännande i kön** (ägaren 2026-11-10, byggs nu parallellt med S1): personligt välkomstmejl utifrån svaren i kön (tidigare program, bransch, anställda), förifyllt `/kom-igang`, Kom igång-listan anpassad efter bransch och program, högst två uppföljningsmejl (ingen inloggning efter 2 dagar, inget inflyttat efter 5 dagar, med avregistrering), och en lista i /hq över hur långt varje godkänt företag har kommit. Avsändare nonox.app, svar till andreas@stafegroup.com, undertecknat av Andreas, ingen bokningslänk.
16. **Länktext på startsidan** (ägaren 2026-11-10): "Så fungerar det i manualen →" blir "Läs mer i manualen →"; följer med i samma push som S1-P9.
17. **Startsidans sektioner för Kök och Körjournal** (ägaren 2026-11-10): egna funktionskort med riktiga skärmbilder (`kok/recept-ratt`, `personal/korjournal`) och länk till manualen, som Arbetsorder och Återkommande intäkter; Aktiebok och Kundportal visas som "Kommer snart" tills juristen godkänt dem. Följer med i samma push som S1-P9.
18. **Prova utan att registrera för inloggade** (ägaren 2026-11-10): knappen "Prova utan att registrera" visas även för den som är inloggad och leder då till en sida som förklarar att demon kräver att man loggar ut eller öppnar ett privat fönster; manualens steg 1 säger detsamma.
19. **En investering av flera fakturor** (kundönskemål via ägaren 2026-11-10): i anläggningsregistret kan flera inköp (leverantörsfakturor eller verifikationer) läggas till samma tillgång, så att anskaffningsvärdet byggs upp av alla fakturor och avskrivningen börjar när tillgången tas i bruk; i dag blir varje fakturarad en egen tillgång. Komponentavskrivning finns redan för K3; under K2 läggs byggnad och mark in som två tillgångar.
20. **Tolka underlag i verifikationen syns även utan NONOX AI** (kundönskemål via ägaren 2026-11-10): tolkningen med bokföringsförslag finns redan i verifikationen när NONOX AI är påslagen; när den är avstängd visas i stället en rad som förklarar funktionen och länkar till inställningen, så att den går att hitta. Manualens artikel om underlag säger detsamma.
21. **Enhetstabellen styr alla enheter, ingen fritext** (ägaren 2026-11-10, byggs i kväll ovanpå M1): företagets enhetsregister (M1, ADR-071 §12.1) är det enda stället enheter skapas och ändras; fakturarader, offert- och orderrader, avtalsfakturor, offertmallar, recept och andra rader väljer enhet ur registret i stället för att skriva fritt. Gamla fritextenheter mappas mot registret vid migreringen, okända skapas som enheter i registret. Utskrifter, API och Peppol fortsätter visa enhetens kod.
22. **Demoföretagets arbetsorder saknas** (upptäckt vid granskning 2026-11-10): demoseedningen av Snickeri Norrby Demo AB avbryts med "Arbetsorder: This action is unauthorized." (`WorkOrdersExtras`), så demon och skärmbilderna saknar arbetsorder. Rättas så att demon får sina arbetsorder igen.
23. **Dokumentationen ikapp** (ägaren 2026-11-11): manual, guider, ändringslogg, funktionslista och startsidans sektioner (byggs).
24. **Organisationsnummeruppslag från eget register** (ägaren 2026-11-16, undantag från frysen "eftersom detta underlättar onboard"): när organisationsnumret skrivs in fylls namn, adress och företagsform i från NONOX företagsregister (ADR-047), och i kom-igång föreslås bransch, arbetsgivare och en K2-notis. Integritetspolicyn får en egen version.
25. **Planering i toppklass** (`planering-toppklass`, ägaren 2026-11-17: "best in class", byggs före juridikversion 1.9 enligt ägaren samma dag; luckor mot marknadens ledande schemaverktyg: (1) bemanningsbehov per timme och dag ur bokförd försäljning och kassakopplingarna, med mål för bemanningen; (2) budget för personalkostnad per vecka och avdelning som varnar under planeringen; (3) förslag till schema, halvautomatiskt först, som följer arbetstidsreglerna, kompetenserna och tillgängligheten och fördelar passen rättvist; människan godkänner alltid; (4) uppgifter i passen, även återkommande, med avbockning; (5) meddelanden till personalen kopplade till schemat; (6) godkänd semester och frånvaro syns i schemat och ger varning; (7) pass kopplade till kostnadsställen i bokföringen; (8) schema över flera företag och enheter för kedjor. ADR-037 lade automatisk schemaläggning, prognoser och chatt utanför ramen; ett tillägg till ADR:n krävs innan något byggs).
26. **NONOX som ERP** (`erp`, ägaren 2026-11-18: "Bygg in alla erp sakerna ovan inklusive mindre kraven", går före feature freeze; ADR-081 krävs innan något byggs). Luckor: (1) koncernredovisning med konsolidering, eliminering av koncerninterna poster och koncerninterna transaktioner (bygger vidare på ADR-060); (2) budget och prognos per konto, kostnadsställe och projekt, utfall mot budget och rullande prognos; (3) inköpsprocessen: inköpsanmodan, attest av order, inköpsorder (ADR-071), beställningspunkter och matchning order–mottagning–faktura; (4) lagret på djupet: batch- och serienummer, flera lagerställen med flytt, plock och pack; (5) materialbehovsplanering ur order och prognos; (6) projektredovisning med budget, upparbetat och fakturering mot plan. Mindre krav: (7) rapportbyggare och analysvy över modulerna; (8) konfigurerbara attest- och godkännandeflöden; (9) dokumenthantering; (10) behörigheter per kostnadsställe eller enhet.
27. **NONOX signering i toppklass** (**klar 2026-11-22**: S1–S21 i drift utom BankID (S18, uppskjutet); försegling, långtidsvalidering, kontrollsida och extern tjänst är avstängda på nonox.app tills eIDAS-frågan är besvarad) (`signering-toppklass`, ägaren 2026-11-18: "Se till att modulen nonox signering blir lika bra som" en öppen e-signeringsprodukt, "Använd inte tjänsten men alla funktioner och idéer som skulle göra vår signering bättre"; går före feature freeze; tillägg till ADR-046 krävs innan något byggs; ingen kod kopieras). Luckor: (1) flera undertecknare i ordning och kopiemottagare; (2) fält i PDF:en per undertecknare (signatur, initialer, datum, namn, text, tal, kryssruta, listval); (3) kontroll av undertecknaren med åtkomstkod eller engångskod per e-post; (4) behandlingshistorik med hashkedja; (5) PAdES-förseglad PDF med eget eller självsignerat certifikat och tidsstämpel; (6) publik kontrollsida där filen hashas i webbläsaren; (7) versionerat samtycke till elektroniska handlingar; (8) mallar med roller; (9) sista dag som kan ändras och automatiska påminnelser; (10) fristående dokument, valfri PDF; (11) lagringstid per företag, registerutdrag och radering för undertecknare; (12) avancerad och kvalificerad signatur via en utbytbar leverantör (BankID).
28. **Prislistor och kundavtal i toppklass** (`prislistor-kundavtal`, ägaren 2026-11-19: "vi skall sedan bygga prislistor och kundavtal så vi får in detta i NONOX fort och vi skall ju såklart ha den bästa och enklaste sättet att arbeta med prislistor och kundavtal så vi blir ledande på detta också"; går före feature freeze, efter 26 och 27; ett ADR krävs innan något byggs). Luckor i dag: bara radrabatt i procent. Utredning först: prislistor (flera, med giltighetstid och valuta), kundpris och kundavtal med giltighetstid, rabattstegar och kvantitetspriser, prisuppdatering i procent eller från fil, och att rätt pris väljs av sig självt på offert, order, faktura, kundportal och kassa.
    ADR-082 godkänd av ägaren 2026-11-20 ("ja till alla", alla 17 beslut enligt rekommendation). **Klar 2026-11-22**: P1–P10 i drift (c86afe24). Ägarens beslut 2026-11-22: krediteringar och återbetalningar kontrolleras inte mot lägsta täckningsgrad (Leads rekommendation), och kampanjer får ett kanalval (P11, i drift 2026-11-22, dbd0f5ab).
    ~~Uppföljning från P3 (juristgranskning 2026-11-20): ta med radernas `price_source` och `price_explanation` för utfärdade fakturor i arkivpaketet (`export:archive`), som i dag bara har fakturan som PDF.~~ Klart 2026-11-23: `kundfakturor/Prisuppgifter.csv` i arkivpaketet, med valuta och à-pris i fakturans valuta.
29. **BAS-kontoplanen enligt BAS-kontogruppens svar** (`bas-villkor`, svar per e-post 2026-11-19, issue #40): kontonummer och kontonamn är fria att använda om det är senaste versionen och det står att det är BAS kontoplan. (1) Hänvisning "Kontoplanen bygger på BAS kontoplan 2026 från BAS-kontogruppen, bas.se" på kontoplanssidan, i manualens artikel och i README; (2) kontrollera varje konto i `database/data/bas/2026/` mot BAS officiella XLS och rätta nummer och namn, och ta bort manualens förbehåll när det är gjort; (3) en årlig rutin för att gå över till BAS 2027 när den kommer, med migrering av befintliga företags kontonamn bara där användaren inte själv har ändrat dem. Den betalda JSON-filen (4 000 kr) och Bokföringsboken eller Bokslutsboken (40 000 respektive 35 000 kr per år) köps inte nu; deras villkor tillåter inte att de läggs i ett öppet förråd. Liten juridisk efterlevnad, går före 28.
30. **Signering: ägarens svar 2026-11-19** (`signering-svar-1119`, uppföljning av 27, byggs tillsammans med S14): (1) mejlen efter signering (S13) visades för ägaren 2026-11-19; (2) AGENTS.md §4 får `signing:settings`, `signing:privacy` och den nya `signing:hold` (ägaren: "fixa"); (3) redovisningskonsulten får sätta och häva bevarandespärr på en signering, genom en egen behörighet `signing:hold` (ägare, administratör, redovisningskonsult) på samma sätt som `documents:hold`, medan lagringstider och registerutdrag stannar hos ägare och administratör; (4) en engångskod per e-post krävs innan filerna i ett konfidentiellt kuvert laddas ner via nedladdningslänken (S13), med samma skydd mot dubbelskick som inloggningen.

31. **Härdning efter extern säkerhetsrapport 2026-11-22** (`sakerhet-1122`, ägaren: "fixa akut om det är säkerhetsproblem"): `state` krävs vid `/anslut` (i drift, 34e859b2). ~~Kvar~~ Klart i kod 2026-11-23 (b964dc5e): (1) PDF-motorn i en sandlåda (bubblewrap eller Landlock) som en användare utan läsrätt till `.env` och lagringen, villkor innan försegling slås på i den driftade tjänsten (ADR-046) — byggd med bubblewrap, nät bara för tidsstämpel och valideringsdata, `NONOX_PDF_ENGINE_REQUIRE_SANDBOX` spärrar försegling och långtidsvalidering; ~~kvar för ägaren: installera bubblewrap och pröva `signing:engine-doctor` på servern, samt lösenord på Redis innan nätoperationerna körs~~ klart 2026-11-28 på ägarens uppdrag: PDF-motorn installerad och körs i bubblewrap (AppArmor-profil för `bwrap`), `signing:engine-doctor` grön, Redis kräver lösenord för alla sajter på servern (docs/drift/pdf-motorn.md); ~~(2) versions- och uppdateringsråd för den frivilliga bildstacken~~ klart 2026-11-23: råden står i NONOX i egen drift, och HEIC läses nu bara med HEIC-avkodaren efter kontroll av filens början (förut kunde en SVG med namnet .heic nå SVG-avkodaren vid artikelbilder); ~~(3) låst lista över tillåtna klasser i `PendingAuthorization`~~ klart 2026-11-23: konstant med kommentar och test, och en manipulerad session ger nu ett avslag i stället för ett TypeError.

32. **Färdplanen i ordning** (ägaren 2026-12-04: "take them in order"): färdplanens punkter 1–7 väntar på andra (myndigheter, leverantörer, avtal eller ägarens beslut). Punkt 8, `loneaar-2027`, arbetas nu: 2027 års värden kontrolleras mot de publicerade källorna (2026-12-04: inkomstbasbelopp, statslåneränta och Foras premier inlagda; Skatteverkets belopp, skattetabellerna med en ny kolumn för födda 1960 och ITP 1 väntar).

Ägarens ordning 2026-11-09 för det som pågår: (a) skärmbilder till de nya manualartiklarna, (b) databasanvändarna och demodatabasen på nonox.app, (c) status på önskelistan i färdplanen, (d) NONOX SaaS med Stripe.

Ägarens beslut 2026-11-08:
- "Prova utan att registrera" (ADR-077) körs i en egen demodatabas. Spärrarna i produktionsdatabasen får inga undantag. Bara den särskilda demodatabasen får tömmas eller byggas om, och påslag i produktion kräver ägarens bekräftelse vid driftsättningen.
- Separata databasanvändare (ADR-079 steg 2): en ägare som bara kör migreringar, en appanvändare utan rätt att ändra tabeller, spärrar eller funktioner, och en läsanvändare. Omställningen av nonox.app görs i ett underhållsfönster enligt en runbook.

Ägarens beslut 2026-11-18:
- NONOX signering i toppklass (punkt 27) byggs: alla funktioner och idéer från referensen, utan att använda tjänsten eller kopiera kod.
- Tillägget till ADR-046 godkänt: alla rekommenderade beslut gäller, också PDF-motorn i Python (frivillig vid egen drift). Undantag: BankID byggs inte nu (S18 skjuts upp); leverantörsramen (S17) byggs ändå. Försegling, långtidsvalidering och kontrollsidan (S10–S12) slås inte på i den driftade tjänsten förrän juristfrågan om betrodda tjänster enligt eIDAS är besvarad.
- NONOX som ERP (punkt 26) byggs med alla tio luckor, också de mindre kraven. Ordning: ADR-081 först, sedan paketen i den ordning ADR:n anger.
- ADR-081 godkänd ("Ja"): alla 24 rekommenderade beslut gäller, och de nya behörigheterna och rollen Enhetschef (`unit_manager`) står i AGENTS.md §4. Koncernredovisningens steg 2 (E29–E31) väntar på redovisningskonsultens svar på H2 och H4.

Ägarens beslut 2026-11-17:
- Planering i toppklass (punkt 25) byggs nu, före juridikversion 1.9.
- Juridikversion 1.9 (villkor och personuppgiftsbiträdesavtal, Stripe-texterna) skjuts: aviseringen skickas 2026-12-05, förhandsgranskning till ägaren först.
- Juridikversion 1.9 (ägaren samma dag, Leads rekommendation): gäller för nya kunder från 2026-12-05; befintliga kunder får varslet 2026-12-05 och 1.9 gäller för dem från 2027-02-03 (60 dagars varsel, villkoren §12). Ett befintligt företag som kopplar Stripe före dess godkänner 1.9 med en kryssruta. Biträdesavtalet tar också med Planering.
- Aktieboken ska gå att slå på på nonox.app: nyckeln till hashkedjan skapades i prod-.env 2026-11-17.

Ägarens beslut 2026-11-12:
- Kön ovan byggs klart, med M7 (väggskärmen) och branschsidan för tillverkande företag. Nya önskemål från ägaren går inte in i kön, utan läggs på raden "Önskemål som inte byggs nu" (och på /fardplan som Önskemål när de är publika).
- "Prova utan att registrera" är påslagen på nonox.app med en egen demodatabas. Varje driftsättning migrerar även demodatabasen.

Önskemål som inte byggs nu: **NONOX Förening för idrottsföreningar** (ägaren 2026-11-16, större önskemål; regelblad med källor, fem faser och L-frågor i `docs/specs/rules/idrottsforening.md`: bokföring som kassabok, avgifter med "betald till och med", Swish- och OCR-matchning, LOK och andra bidrag, ersättningar till ledare och domare med gränsbevakning, lotterier, kiosk och skattestatus, årsmötespaket och kassörsbyte; ekonomin, inte medlemsregister eller närvaro; prisidé 995 kr per år, ej beslutad), bordsbokning, installationsanvisningar och skript för egen server (`egen-server-guide`, ägaren 2026-11-09), koppling till webbutik (`kassa-och-ehandel`, kommer senare), **koppling till Shopify** (`shopify`, ägaren 2026-11-19: en tredje drivrutin i kassamodulen bredvid Zettle och Onslip; fas 1 ordrar, returer och Shopify Payments-utbetalningar som dagliga utkast, fas 2 artiklar och lager, fas 3 B2B och fler betalsätt; underlag i ägarens PDF "NONOX vs Pyramid + Shopify-kopplingen", inte i repot), **publik enkät om nuvarande system** (`bytesenkat`, ägaren 2026-11-21: en öppen sida där användare av andra program anger program, årskostnad, vad de saknar, om de skulle byta och vad som avgör; kräver juristgranskning av personuppgifter, samtycke och hur svaren får användas i jämförelser och marknadsföring). Byggs inte: webbshop, eget kassasystem.

## Statuskontroll 2026-11-07

Kontrollerad mot koden av sanningsrevisorn, med underlag i [statuskontroll-2026-11-07.md](statuskontroll-2026-11-07.md). Arbetet styrs från och med i dag av [spec:en](../specs/nummer-1-spec.md), och filerna ägs enligt [ownership.md](../specs/ownership.md).

| Område | Enligt koden 2026-11-07 |
|---|---|
| NE-bilaga, INK4 | ADR-053 är **Accepted**. NE-bilagan är **spärrad**: parametrarna för 2026 har `verified: false` tills en människa har kontrollerat dem (beslut 2026-11-06). INK4 är inte spärrad. |
| Moms-API | Steg 1, testtjänst och pilotanvändare. Avslag från Skatteverket på driftsatt tjänst 2026-11-06, eftersom AI Reports Sweden AB saknar F-skatt och momsregistrering. Begäran om byte till GrantPilot AB är skickad 2026-11-07. |
| AGI-API | **Byggt** bakom pilotspärren (paket B2). Bevis från testtjänsten saknas. |
| Skattekonto, kundhändelser | **Byggda** bakom pilotspärren (paket B3, B4). Bevis från testtjänsten saknas. |
| iXBRL | Nedladdning för aktiebolag i beta (E.2). Inlämning till Bolagsverket finns inte. |
| K3-årsredovisning | **Inte byggd.** Bara spärren och K2-facit (F.1). Regelbladet `docs/specs/rules/s1.md` är klart. |
| Koncern | Intern koncernöversikt **byggd** (G.1). Konsoliderad rapport och koncernredovisning enligt ÅRL är inte byggda. Regelbladet `docs/specs/rules/s2.md` är klart och citatkontrollerat. |
| MCP-servern | ADR-063 är godkänd (beslut 18) med villkoret att den släpps först när juristens text finns i integritetspolicyn. Slutpunkten svarade utan spärr; rättas i paketet "publika påståenden 2026-11-07". |
| Peppol, bankläsning | Byggda, ingen leverantör påslagen på nonox.app. |

Byggt 2026-11-06 men inte listat nedan förrän nu: ADR-064 (NONOX API och NONOX Connect), villkor och integritetspolicy version 1.6, "Jag har granskat siffrorna", bekräftelse av K2-villkoren i bokslutet, konsultens granskningslistor i `docs/granskning/`, rättelsebatchen kl. 13.30 och spärren av NE för 2026. Allt driftsattes i 7ce7f858 och är grönt i CI.

## Statuskontroll 2026-11-06 (ersatt av 2026-11-07)

| Område | Enligt uppdraget | Enligt koden |
|---|---|---|
| NE-bilaga, INK4 | Levererad, ADR-053 står som Proposed | Stämmer |
| Moms-API | Steg 1, testtjänst och pilotanvändare | Stämmer. Driftsatt på nonox.app (112ade38) med testnycklar och `SKATTEVERKET_PILOT_USERS` |
| Peppol | Byggd | Stämmer. Ingen leverantör påslagen på nonox.app; står redan som "kommer snart" |
| Bankläsning | Byggd | Byggd, men **ingen leverantör påslagen på nonox.app**. Stod ändå som live på de publika sidorna, vilket rättas i spår A |
| AGI-API | XML finns, API saknas | Stämmer |
| Skattekonto, kundhändelser, iXBRL, K3-årsredovisning, koncern | Inte byggda | Stämmer |

---

Package: B1, momsrutor 06, 07, 08 och 37
Status: done (kod) / blocked (testtjänstbevis)
Evidence: `app/Domain/Vat/VatBoxes.php` kopplar redan:
- ruta 06 till 3401–3403 (uttag)
- ruta 07 till underlaget räknat ur VMB-momsen på 2616, 2626 och 2636
- ruta 08 till 3913
- ruta 37 och 38 till ett konto som företaget självt knyter till rutan (`accounts.vat_box`); BAS har inget konto för dem
`MomsPayload::FIELDS` skickar alla fyra till Skatteverket. Testerna i `tests/Feature/Vat` täcker beräkningen.
Public claim now allowed: "Momsdeklarationen räknas fram med alla rutor."
Public claim still not allowed: "Momsdeklarationen lämnas direkt till Skatteverket." Det gäller bara pilotanvändare i testtjänsten.
Open legal-verify items: `VatBoxes` (koppling konto–ruta mot aktuell BAS-momsrapport; negativ marginal i ruta 07; försäljning av anläggningstillgång i ruta 05; 2649 blandad verksamhet)
Human decisions needed: 1 (test-BankID), 4, 5
Next package: B2, AGI steg 2

---

Package: A, sanningsrevision
Status: done
Evidence: `docs/status/sanningsrevision.md`. LandingPage-, IndustryPages-, StartPage-, Changelog- och ManualTest gröna. En oberoende granskning (marknadsrätt, fakta, kod) gav fyra fynd, och alla är rättade.
Public claim now allowed: jämförelsen med Accounted, med uppgifter enbart från deras egna sidor; "Läser Peppol-fakturor i inkorgen".
Public claim still not allowed: att bankkoppling, Peppol eller direktinlämning till Skatteverket finns i nonox.app; att NONOX ensamt erbjuder öppen källkod och egen drift.
Open legal-verify items: Björn Lundéns bankkoppling ("Ingår i Total" eller tillägg); vilka villkor som gäller för Accounteds "Allt ingår".
Human decisions needed: 8 (pris för integrationer)
Next package: B2

---

Package: B2, AGI steg 2 (ADR-054)
Status: partial (byggt och granskat; bevis från testtjänsten saknas)
Evidence: `tests/Feature/Payroll/AgiSkatteverketTest.php` (43 tester), med svar byggda från RAML för AGD inlämning 1.7.7 och hantera redovisningsperiod 1.2.8. En oberoende granskning gav åtta fynd, och alla är rättade. En omkontroll fann två rester, och båda är rättade.
Public claim now allowed: inget nytt. Funktionen är bakom pilotspärren.
Public claim still not allowed: "Arbetsgivardeklarationen lämnas direkt till Skatteverket."
Open legal-verify items: integritetspolicy och personuppgiftsbiträdesavtal för AGI till Skatteverket. Fyra frågor till Skatteverket (provider-verify) om ersättning av utkast, organisationscertifikat eller e-legitimation, formatet på scope och formatet på händelsetext.
Human decisions needed: 1, 4, 5
Next package: C

---

Package: C, Peppol och bank inför lansering
Status: done (kod) / blocked (avtal)
Evidence: `tests/Feature/Banking/BankingLaunchTest.php`, `tests/Feature/Peppol/{PeppolLaunchTest,PeppolReceiptTest}.php` och `tests/Feature/Hq/HqIntegrationsTest.php`: 260 gröna i katalogerna för bank, Peppol, inkorg och HQ. En oberoende granskning gav fyra fynd, och alla är rättade. Nödstoppen heter `NONOX_BANKING_PAUSED` och `NONOX_PEPPOL_PAUSED`. Checklistorna finns i `docs/status/lansering-bank.md` och `docs/status/lansering-peppol.md`. ADR-055 (betalningsinitiering, Proposed) har inte lett till någon kod.
Public claim now allowed: inget nytt förrän avtalen är tecknade.
Public claim still not allowed: bankkoppling och Peppol som live.
Open legal-verify items: listade i båda lanseringsdokumenten.
Human decisions needed: 2, 3, 8
Next package: D1

---

Package: D1, skatt i bokslutet (ADR-056)
Status: done (kod), Beta
Evidence: `tests/Feature/Closing/TaxProposalTest.php` (27 tester); AUD-BOK-1 i `K2FullYearTest` är nu ett riktigt test. En oberoende skattegranskning mot IL (1999:1229) gav åtta fynd. Det allvarligaste: privatbostadsföretag fick ett förslag på hela resultatet. Alla åtta är rättade och kontrolleras nu igen.
Public claim now allowed: "Bokslutet föreslår årets skatt för aktiebolag, och en person bekräftar den innan något bokförs."
Public claim still not allowed: att skatteberäkningen är granskad av en redovisningskonsult; att särreglerna för ekonomiska föreningar hanteras.
Open legal-verify items: listade i ADR-056 (fondkontots år, sexårsräkningen, innehållet på kontona 6072, 6982, 6992, 8423 och 8314, avrundning, föreningsregler).
Human decisions needed: 7
Next package: D2, importmoms för varor från länder utanför EU

---

Package: D2, importmoms för varor från länder utanför EU (ADR-057)
Status: done
Evidence: `tests/Feature/Vat/ImportVatTest.php` (32 tester), bland dem Skatteverkets eget exempel: 105 000 + 12 600 ger ruta 50 = 117 600, ruta 60 och 48 = 29 400. En oberoende momsgranskning mot ML (2023:200) och Skatteverkets sida om import bekräftade beräkningen. Den gav fyra fynd, och alla är rättade.
Granskningen hittade också ett fel som fanns sedan tidigare. Ruta 20 och 23 tog inte med BAS 2026-kontona 4075–4077 och 4065–4067. Felet är rättat, och ändringsloggen har fått en post av typen Rättat.
Public claim now allowed: "Import av varor från länder utanför EU: du skriver in beloppen från Tullverkets tullräkning och NONOX föreslår verifikationen."
Public claim still not allowed: att tullräkningen läses in automatiskt; att centraliserad tullklarering hanteras.
Open legal-verify items: motkontona 4080 och 4540; vilken period ett ändrat beslut från Tullverket hör till; blandad verksamhet.
Human decisions needed: 7
Next package: B3, kundhändelser

---

Package: B4, skattekontot (ADR-054 steg 3)
Status: partial (byggt och granskat; bevis från testtjänsten saknas)
Evidence: `tests/Feature/TaxAccount/SkatteverketSkattekontoTest.php` (30 tester), med svar från RAML för Skattekonto 2.1.0. En oberoende granskning gav fyra fynd. Det viktigaste: arbetsgivaravgiften föreslogs på 2731 när lönemodulen bokför på 2730. Alla fyra är rättade, och kopplingstabellen är skyddad mot ändring av en trigger i databasen.
Public claim now allowed: inget nytt. Funktionen är bakom pilotspärren.
Public claim still not allowed: "Skattekontot stäms av automatiskt mot Skatteverket."
Open legal-verify items: om skattekontoutdraget ska sparas som verifikation; preliminärskatt och ränta för EF, HB och KB; om intäktsräntan är skattefri; om en skuld hos Kronofogden ligger kvar på 1630.
Human decisions needed: 1, 4, 5
Next package: B3, kundhändelser

---

Package: B3, kundhändelser (ADR-054 steg 4)
Status: partial (byggt och granskat; bevis från testtjänsten saknas)
Evidence: `tests/Feature/Skatteverket/KundhandelserTest.php` och `tests/Tenancy/SkatteverketEventTenancyTest.php`, sammanlagt 30 tester. Svaren är byggda efter svarsschemat i RAML för Kundhändelser 4.0.5, eftersom exemplen där är bortkommenterade. En oberoende granskning gav två fynd, och båda är rättade. Händelserna visas bara för den som själv hämtade dem (Allmänna villkor §2 och §5.1). En begäran räknas som väntande bara om den är den senaste i sin kedja (`kopplingsId`).
Public claim now allowed: inget nytt. Funktionen är bakom pilotspärren.
Public claim still not allowed: "Skatteverkets meddelanden visas i NONOX."
Open legal-verify items: om händelserna får delas med andra användare i företaget; rättslig grund; lagringstid i två år; vem som är mottagare och personuppgiftsansvarig (villkoren 7.4).
Human decisions needed: 1, 4, 5
Next package: E, digital årsredovisning (iXBRL)

---

Package: E.1–E.2, digital årsredovisning (ADR-058)
Status: partial (E.2 byggt och granskat; E.3–E.5 återstår)
Evidence: `tests/Feature/AnnualReport/IxbrlAnnualReportTest.php` och `IxbrlRoundingTest.php`. Testerna kontrollerar att varje belopp i PDF:en är märkt i iXBRL-filen med samma värde. Med taxonomipaketet utpekat är varje begrepp kontrollerat mot taxonomin. En oberoende granskning gav fem fynd, och alla är rättade. Ett av fynden ändrar avrundningen i årsredovisningen: nu är varje summa summan av de avrundade raderna.
Public claim now allowed: "Årsredovisningen kan laddas ner som iXBRL-fil (Beta), avsedd för digital inlämning."
Public claim still not allowed: "Lämna årsredovisningen digitalt till Bolagsverket."
Open legal-verify items: var en avrundningsdifferens i balansräkningen ska ligga; detaljer ur Bolagsverkets tillämpningsanvisning (beslut 15).
Human decisions needed: 12, 13, 14, 15
Next package: E.3

---

Package: F.1, spärr för K3 och K2-villkoren (ADR-059)
Status: done
Evidence: `tests/Feature/AnnualReport/{K3GuardTest,AnnualReportGoldenTest}.php` och `tests/Feature/Company/K2ConditionsTest.php`. Facit för K2-utskriften i HTML och iXBRL ligger i `tests/Fixtures/annual-report/`. En oberoende granskning fann ingen väg kvar till en falsk K2-rapport. Den gav fyra fynd om formuleringar, och alla är rättade.
Public claim now allowed: inget nytt.
Public claim still not allowed: "Årsredovisning enligt K3."
Open legal-verify items: juristgranskning av villkors- och vägranstexterna; den lydelse av punkt 1.1 som gällde före 2026.
Human decisions needed: 16
Next package: F.2

---

Package: G.1, koncernöversikt (ADR-060)
Status: done
Evidence: `tests/Feature/Group/GroupOverviewTest.php` och `tests/Tenancy/GroupTenancyTest.php`, 22 tester. En oberoende granskning fann ingen läcka mellan företag. Den gav två mindre fynd, och båda är rättade. Ett läckage som uppstod i rättelsen, där man kunde se om en annan användares koncern fanns, är också stängt.
Public claim now allowed: "Koncernöversikt för egna bolag, som intern rapport med förslag på elimineringar."
Public claim still not allowed: "Koncernredovisning."
Open legal-verify items: att BAS-konton föreslås genom att namnet innehåller "koncern".
Human decisions needed: inga nya.
Next package: G.2 (beslut krävs)

---

Package: H.1 och H.1b, övertidsarter och OB eller övertid (ADR-033)
Status: done (kod), juridisk granskning återstår
Evidence: `tests/Unit/Planning/OvertimeKindsTest.php` (13 tester) och `tests/Feature/Agreements/AgreementOvertimeKindsTest.php` (9 tester), med belopp räknade för hand. Varje värde hänvisar till avsnitt och sida i Gröna Riksavtalet 2025–2027 och i Detaljhandelsavtalet. En granskning och en omkontroll gav sammanlagt nio fynd, och alla är rättade.
Felet i Detaljhandeln, där både OB och övertid betalades, är rättat. Ändringsloggen har fått en post av typen Rättat.
Public claim now allowed: "Övertid och mertid delas upp i avtalets egna arter för Gröna Riks och Detaljhandeln."
Public claim still not allowed: att avtalen är kompletta (se `docs/manual/sv/avtal/det-har-gor-avtal-inte-annu.md`).
Open legal-verify items: listade i ADR-033 (kvittning, de två första timmarna, 00–06, minimum på fridag, OB vid komptid).
Human decisions needed: 7
Next package: H, nästa luckor (ålderstillägg, helgdagar, semester)

---

Package: D4, förmånsvärde för bil (ADR-061), och rättelse av drivmedelsförmånen
Status: done (kod), Beta
Evidence: `tests/Feature/Payroll/CarBenefitTest.php` (21 tester) och `FuelBenefitTest.php` (5 tester). Skatteverkets exempel ger exakt 72 045 kr. En oberoende granskning mot IL 61 kap. bekräftade formeln och 2026 års värden. Den gav fyra fynd om registret och prestandan, och alla är rättade.
Under arbetet hittades ett fel som finns i produktion i dag: drivmedelsförmånen gav arbetsgivaravgifter på värdet × 1,2 i stället för på marknadsvärdet, och ruta 098 skrevs inte. Felet är rättat och har fått en post i ändringsloggen av typen Rättat.
Public claim now allowed: "Bilförmån räknas automatiskt enligt 61 kap. inkomstskattelagen (Beta)."
Public claim still not allowed: att drivmedelsförmånen räknas automatiskt (den skrivs in för hand), och att bilar som blev skattepliktiga före juli 2021 hanteras.
Open legal-verify items: listade i ADR-061.
Human decisions needed: 7, 17
Next package: —

---

Package: D5, betalfiler i utländsk valuta (ADR-014 och ADR-025)
Status: done (kod) för Handelsbanken och Nordea
Evidence: `tests/Feature/Payables/ForeignPaymentFilesTest.php` (60 tester). Utfilerna för betalningar i kronor är kontrollerat identiska med de tidigare för alla sex bankerna. En oberoende granskning fann inget som kan styra om pengar till fel mottagare. Den gav sex förslag på härdning, och alla är gjorda: snävare gräns för automatisk bokning, betalningskod från 120 000 kr, kontroll av IBAN med mod-97, teckenuppsättningen för SWIFT, en valuta per fil och land från ögonblicksbilden. Under härdningen hittades och rättades också ett eget fel i XML-filen när ett block innehöll flera betalningar.
Public claim now allowed: "Leverantörsfakturor i tio utländska valutor kan betalas med betalfil hos Handelsbanken och Nordea."
Public claim still not allowed: övriga banker; att filerna är provade i bankernas testmiljöer.
Open legal-verify items: hur gränsen för betalningsrapportering ska mätas; XSD-validering och testfiler hos bankerna.
Human decisions needed: inga nya.
Next package: —

---

Package: D3, K10-underlag (ADR-062)
Status: done (kod), Beta
Evidence: `tests/Feature/IncomeTax/K10Test.php` (43 tester) och `tests/Tenancy/K10TenancyTest.php`, med Skatteverkets egna exempel. En oberoende skattegranskning mot IL 57 kap. i lydelsen enligt SFS 2025:1361 gav fem fynd. Det viktigaste var att lönekörningarna ersatte bokföringen för hela året. Alla fem är rättade.
Public claim now allowed: "K10-underlag enligt 3:12-reglerna från 2026, med SRU-fil (Beta)."
Public claim still not allowed: K10 för inkomstår 2025, avsnitt C (försäljning), K10A och K13.
Open legal-verify items: listade i ADR-062 (avrundning, vilka konton som räknas som kontant ersättning, utbetald eller bokförd lön, 50-gångersspärren, när en utdelning kan disponeras).
Human decisions needed: 7
Next package: —

---

Package: E.3, validering av iXBRL i CI
Status: done (utan Bolagsverkets testmiljö)
Evidence: `scripts/fetch-xbrl-taxonomy.sh` (SHA-256 `47e56bca68c052b751ed8e0759fa9b04a6fa09b1d2b47ae2df4187d0ea2fe559`) och `scripts/validate-ixbrl-arelle.sh`. Arelle 2.47.4 ger 0 fel och 0 varningar på båda exempelfilerna. Jobbet stoppar bygget vid fel.
Public claim now allowed: inget nytt.
Public claim still not allowed: att Bolagsverket har godkänt filerna.
Open legal-verify items: —
Human decisions needed: 12, 13, 15
Next package: E.4

---

Package: I.1, MCP-server på NONOX Connect (ADR-063)
Status: done (kod), Beta, väntar på beslut
Evidence: `tests/Feature/Connect/McpServerTest.php` och `tests/Tenancy/McpTenancyTest.php`. Säkerhetsgranskningen fann inga allvarliga brister. Två mindre brister är rättade.
Public claim now allowed: inget förrän beslut 18 är fattat.
Public claim still not allowed: att AI-assistenter kan bokföra, skicka eller betala.
Open legal-verify items: AI-leverantörer som mottagare (beslut 18).
Human decisions needed: 18
Next package: —

---

Package: Spår A 2026-11-07, sanna publika påståenden
Status: done
Evidence: `tests/Feature/PublicClaimsGuardTest.php` (påståendet att allt ingår kräver noten om NONOX Connect; NE lovas inte medan parametrarna är okontrollerade), `tests/Feature/Connect/McpServerTest.php` (MCP avstängt som standard, ingen rutt). Två granskningsomgångar, inga kvarvarande fynd av medelhög eller högre allvarlighet. Hela sviten 6 338 gröna efter sammanslagning.
Rule ids covered: marknadsföringslagen 10 § (noten bredvid påståendet), ägarbeslut 18.
Public claim now allowed: inget nytt.
Public claim still not allowed: NE-bilagan som SRU-fil, AI-assistenter via MCP.
Open legal-verify items: `docs/juridik/regelverk.md` anger Stafe Development AB som driftbolag till 2027-01-11 (ERSATT, skickas inte: aviseringen av villkor 1.6 är ersatt av villkor 1.7–1.9; ny avisering om driftbolagsbytet skrivs separat); importen från Fortnox är inte provad mot ett riktigt konto.
Human decisions needed: inga nya.
Next package: —

---

Package: S2-1.1, koncernmodell och behörighet (ADR-060, tillägg 2026-11-07)
Status: done (kod, inget som syns för användaren)
Evidence: `tests/Tenancy/CorporateGroupTenancyTest.php`, `tests/Feature/Group/CorporateGroupTest.php`. Tre granskningsomgångar med fokus på tenancy; alla fynd rättade (innehav som en koncern vilar på, roller som överlever medlemskap, röstorakel, låsordning, ägarbyte). Hela sviten 6 338 gröna.
Rule ids covered: S2-R1d, S2-R10, rättelse C7.
Public claim now allowed: inget nytt.
Public claim still not allowed: "Koncernredovisning", "konsoliderad koncernrapport".
Open legal-verify items: användar-id i andra bolags behandlingshistorik (`docs/gdpr/registerforteckning.md`).
Human decisions needed: S2-D1, S2-H5, S2-H6 (punkt 20 i manskliga-beslut.md).
Next package: S2-1.2, översiktsskärmen.

---

Package: F10 paket 1, JSON-export av bokföringens kärna (ADR-065, Proposed)
Status: done (kod, inget som syns för användaren)
Evidence: `tests/Feature/Portability/{JsonDumpWriterTest,JsonDumpHardeningTest,SchemaPortabilityTest}.php` (31 tester), publicerat schema `docs/portability/nonox-dump.schema.json`. Två säkerhetsgranskningar; alla fynd rättade. Hela sviten 6 338 gröna.
Rule ids covered: —
Public claim now allowed: inget nytt.
Public claim still not allowed: "Exportera all data", import till en ny installation.
Open legal-verify items: export av en kunds lön och CRM-uppgifter av en konsult (F10-3).
Human decisions needed: F10-2, F10-3 (F10-1 beslutad 2026-11-07, se ADR-065).
Next package: F10 paket 2, exportjobb, kryptering och nedladdning.

---

Package: S1-P1, regelverk per räkenskapsår (ADR-059, tillägg 2026-11-07, A.2.1)
Status: done (kod och inställningar)
Evidence: `tests/Feature/Company/FrameworkPerFiscalYearTest.php` och `AnnualReportGoldenTest`. Där visas att 2026 års K2-årsredovisning är byte för byte densamma sedan 2027 bytt till K3. En oberoende granskning och två omkontroller; alla fynd rättade:
- bytet når året som håller på att stängas;
- NE-bilagan följer årets regelverk;
- låsordningen mot fastställelsen;
- ingen K2-bekräftelse utan ett verkligt byte.
Rule ids covered: S1-R1.4, K3 1.4/1.6.
Public claim now allowed: inget nytt (K3-årsredovisningen vägras fortfarande).
Public claim still not allowed: "Årsredovisning enligt K3".
Open legal-verify items: inga nya.
Human decisions needed: inga.
Next package: S1-P4 komponenter (väntar på H4), S1-P6 K3-uppställning.

---

Package: S1-P2, storleksprövning och K3-regler som data (ADR-059, A.2.2, A.2.5)
Status: done (kod, inget som syns för användaren ännu)
Evidence: `tests/Unit/AnnualReport/K3/{K3RulesTest,K3CompanySizeTest}.php`, `tests/Feature/AnnualReport/K3/K3CompanySizeFiguresTest.php` och `tests/Tenancy/PriorYearSizeFigureTenancyTest.php`.
- BFN:s exempel 1–3 ur Vägledning Gränsvärden (2026-09-14) är tester.
- F-S1-a ger större för 2025 och 2026.
- En oberoende granskning och en omkontroll; alla fynd rättade:
  - samma två gränsvärden två år i rad;
  - nystartat företag är mindre först efter en persons bekräftelse;
  - medelantalet anställda avrundas till hela personer;
  - exakt jämförelse av omräknad omsättning;
  - stiftelser och ideella föreningar avgörs av en person.
Rule ids covered: S1-R9, R9.1, R9.2, R1.3 första stycket, R1.4.
Public claim now allowed: inget nytt.
Public claim still not allowed: att NONOX avgör om ett företag är större.
Open legal-verify items:
- avrundning av medelantalet före jämförelsen med gränsvärdet, och uppåt vid x,5;
- vilka företagsformer ÅRL 1:3 tredje stycket omfattar (BFL 2:2–3);
- ÅRL:s lydelser före 2016 och K2 1.1C före 2026.
Human decisions needed: inga (H8 besvarad av BFN).
Next package: S1-P8 kassaflödesanalys, S1-P11.

---

Package: S1-P3, redovisningsprinciper för K3 (ADR-059, A.2.3)
Status: done (kod, ingen skärm ännu)
Evidence: `tests/Feature/AnnualReport/K3/{AccountingPoliciesTest,AccountingPoliciesFirstYearTest}.php`, `tests/Unit/AnnualReport/K3/K3PolicyKeyTest.php` och `tests/Tenancy/AccountingPolicyTenancyTest.php`. K3 25.3, 23.31 och kommentaren till 10.2 är kontrollerade mot BFN:s text. En oberoende granskning och två omkontroller; alla fynd rättade:
- svaren om övergången gäller bara sitt eget år;
- principbyte enligt K3 10.2 och 23.37 spärrar K3-dokumentet, men inte en start efter "inga" eller kassaflödesanalysen;
- en ändring av det första räkenskapsåret flyttar principerna;
- fastställda år skyddas.
Rule ids covered: S1-R2, R5, R6, R7.1, R7.6, R10, K3 10.2, 23.37.
Public claim now allowed: inget nytt.
Public claim still not allowed: "Årsredovisning enligt K3".
Open legal-verify items: inga nya. Fastställelsedagen är ett fält som går att ändra (uppföljning i S1-P11).
Human decisions needed: H4 (komponentpolicyn är inte byggd).
Next package: S1-P11.

---

Package: S1-P6, K3-uppställning och utskrivna belopp (ADR-059, A.4)
Status: done (kod, inget som syns för användaren ännu)
Evidence: `tests/Feature/AnnualReport/K3/{K3ScheduleFixtureTest,K3UnbalancedSheetTest}.php` och `tests/Unit/AnnualReport/K3/K3ScheduleTest.php`.
- F-S1-a:s resultaträkning (2025, 2026) och balansräkning (tre datum) stämmer på öret och som utskrivna hela kronor.
- K2-utskriften är byte för byte oförändrad.
- Antalet frågor är 8 för både K2 och K3.
- En oberoende granskning mot ÅRL bilaga 1–2 och K3 kap. 4, 5 och 29, och en omkontroll; alla fynd rättade:
  - 225x ligger under Övriga avsättningar för skatter;
  - 1081 ligger under utvecklingsutgifter;
  - en verklig obalans spärrar K3-balansräkningen;
  - rubriken heter "Fordringar".
- Hela sviten 6 533 gröna.
Rule ids covered: S1-R4.6, R8.2, R10.
Public claim now allowed: inget nytt.
Public claim still not allowed: "Årsredovisning enligt K3".
Open legal-verify items:
- särskild uppgift om koncernföretag (bilaga 2 p. 14, 15 och 17);
- uppdelningen av inköp på handelsvaror och råvaror;
- placeringen av restkonton mot BAS 2026 (A12);
- var avrundningsdifferensen i balansräkningen ska ligga.
Human decisions needed: H9 (konto 2089 för fonden för utvecklingsutgifter, kontroll mot BAS 2026), H10.
Next package: S1-P7 förändringar i eget kapital.

---

Package: S1-P7, förändringar i eget kapital enligt K3 6.3 (ADR-059, A.1 p. 5, A.4)
Status: done (kod, inget som syns för användaren ännu)
Evidence: `tests/Feature/AnnualReport/K3/K3EquityStatementTest.php` (25 tester) och `tests/Unit/AnnualReport/K3/K3EquityStatementTest.php`.
- F-S1-a:s förändringar i eget kapital 2025 och 2026 stämmer på öret, rad för rad och kolumn för kolumn.
- Raderna följer K3 6.3 a–e. En rest som inte passar någon rad spärrar årsredovisningen med en svensk förklaring som namnger konton och verifikationer. "Övriga förändringar" skrivs aldrig ut.
- Avrundningsdifferensen i PrintedFigures är nu en spärr med förklaring i stället för ett undantag.
- Rättelseverifikationer nettas mot det de rättar. En rättelse av ett tidigare års verifikation som ändrar eget kapital spärrar tills rad b används (S1-P12).
- Utdelning känns igen bara när 2898 ensamt bär samma belopp som minskningen; utdelning ett förlustår fungerar.
- K2-utskriften är byte för byte oförändrad. En fråga, oberoende av antalet verifikationer.
- En oberoende granskning (K3 6.3–6.5 och ÅRL 6:2 andra stycket kontrollerade ordagrant mot BFN och riksdagen) och två omkontroller; alla P1/P2 rättade.
- Hela sviten 6 561 gröna, phpstan och pint rena.
Rule ids covered: S1-R8.3.
Public claim now allowed: inget nytt.
Public claim still not allowed: "Årsredovisning enligt K3".
Open legal-verify items:
- övergången K2→K3 och rättelse av fel från tidigare år på rad b (H7, S1-P12);
- nyemission och återbetalt tillskott som egna rader under d;
- 2093 och 2898 som kännetecken för tillskott och utdelning;
- kvarstående 2099 visas som omföring utan stämmobeslut;
- skatteeffekter som redovisas i eget kapital (K3 kap. 29) saknar källa och spärrar.
Follow-ups: S1-P14 frågeplanen voucher_rows × vouchers utan statistik (gäller även AnnualAccounts::ledger()); S1-P12 ska ta K3-kolumnerna från K3EquityStatement::columns(); ordalydelsen för en bakåtdaterad rättelse.
Human decisions needed: H7, H9, H10.
Next package: S1-P8 kassaflödesanalys.

---

Package: S1-P8, kassaflödesanalys enligt K3 kapitel 7, indirekt metod (ADR-059, A.4)
Status: done (kod, inget som syns för användaren ännu)
Evidence: `tests/Feature/AnnualReport/K3/CashFlowStatementTest.php` och `tests/Unit/AnnualReport/K3/CashFlowPrintedFiguresTest.php`; ny fixtur F-S1-c (mindre företag utan kassaflödesanalys).
- F-S1-a:s kassaflödesanalys 2025 och 2026 stämmer på öret mot expected.json; analysen stämmer alltid mot förändringen i likvida medel (1900–1999) eller vägras.
- Investerings- och finansieringsflöden visas brutto (7.11); checkräkningskrediten netto på egen rad (7.12 b). Räntor och utdelningar separat (7.14), betald inkomstskatt separat (7.17), utbetald utdelning under finansiering (7.16).
- Transaktioner utan betalning spärrar med namngivna verifikationer: köp mot lån, leverantörskredit som inte är betald via leverantörsreskontran samma år, omvandling av lån till tillskott, kvittning. Orealiserade valutakursdifferenser spärrar tills 7.13 är byggd.
- Policy och storlek: `none` ger ingen analys för ett mindre företag men vägras för ett större företag, okänd storlek och varje ekonomisk förening (bostadsrättsförening, ÅRL 2:1); `direct` vägras.
- Ett fast antal frågor (19 med föregående år), säkert även med inaktuell statistik. Alla frågor är filtrerade på företag.
- En oberoende granskning mot K3 kapitel 7 och ÅRL 2:1 och 6:5 samt tre omkontroller; alla P1/P2 rättade.
- F-S1-a: maskin M2 bokförd direkt mot bank, betald ränta med minustecken, serie E utan lucka (Lead-godkänt). Organisationsnummer i F-S1-a och F-S2-a utbytta mot repots befintliga testnummer.
- Hela sviten 6 672 gröna, phpstan och pint rena.
Rule ids covered: S1-R2, S1-R2.1.
Public claim now allowed: inget nytt.
Public claim still not allowed: "Årsredovisning enligt K3", "Kassaflödesanalys".
Open legal-verify items:
- kontomappningen (1800–1899 som investering, 1970/1990 som likvida medel, 2893 som lån, inkomstskattekonton, utdelnings-, ränte- och valutaintervall);
- 1660–1689 och 2860–2879 spärrar tills kategorin är bestämd (1680 är vanligt);
- checkräkningskrediten netto enligt 7.12 b;
- radtexter och vilken rad som tar en avrundningsrest.
Follow-ups: S1-P14 K3EquityStatement-frågans plan med inaktuell statistik; en korrekt ombokad betalningsverifikation får fakturan att se obetald ut (spärrar, fel belopp skrivs aldrig ut).
Human decisions needed: H4, H7, H9, H10.
Next package: S1-P9.

---

Package: Utanför specen — likviditetsprognos med löner, moms, skattekonto och avtalsfakturor (ADR-027, tillägg 2026-11-08)
Status: done (syns på Översikten → statistik, "Likviditet och prognos")
Evidence: `tests/Feature/Overview/LiquidityForecastFlowsTest.php` (21 tester), `tests/Unit/Overview/LiquidityForecastTest.php`, `tests/js/overview-charts.test.mjs`.
- Prognosen räknar nu kundfakturor (återstående belopp), leverantörsfakturor, avtalsfakturor och utkast, nettolön och skatter från lönekörningarna, moms per förfallodag, F-skatt när månadsbeloppet är ifyllt och saldot på 1630.
- Snittresultatet tar bort exakt det som räknas för sig: lönemodulens kostnader utom pension, särskild löneskatt och avtalsförsäkring; 8900–8998 och 7530–7539 när F-skatten räknas; intäkter från avtalsfakturor netto efter kreditfakturor.
- Kontantmetoden: momsen dateras efter väntad betalning, och momsandelen av öppna kund- och leverantörsfakturor räknas.
- Lön som inte är bokförd visas bara för roller med payroll:view. Fast antal frågor, tenancy-test.
- Ett bygge, en kall granskning (3 bekräftade beloppsfel), två omkontroller; allt rättat. Hela sviten efter sammanslagning: 6 695 gröna, phpstan och pint rena.
Kända begränsningar (ADR-027): OSS-moms dateras efter svensk momsdag; pensionsfiltret går på konto, inte lönearts typ; särskild löneskatt på pension utanför lönemodulen; horisonten är tre månader (ägarbeslut om 6/12 väntar).
Next package: CRM-affär → offert (granskas om), S1-P4, S1-P5, S1-P11.

---

Package: S1-P5, förslag på uppskjuten skatt enligt K3 kapitel 29 (ADR-059)
Status: done (beta, Bokslut → Uppskjuten skatt för K3-år i AB och ekonomisk förening)
Evidence: `tests/Feature/Closing/DeferredTaxTest.php`, `tests/Unit/Closing/DeferredTaxProposalTest.php`, `tests/Tenancy/DeferredTaxTenancyTest.php`.
- Skillnad per post, skattepliktig eller avdragsgill enligt teckentabellen i 29.14, skatt avrundad till öre; skattesatsen för året efter balansdagen ur CorporateTaxRules.
- F-S1-a: 904 752,00 / 995 227,20 / 1 085 702,40 på 2240 och förändringen 90 475,20 på 8940, på öret.
- Obeskattade reserver (2100–2199) kan inte bli en post, spärrat i kod och med en CHECK i databasen. Bokförda poster är låsta av en trigger.
- H6: en skattefordran föreslås aldrig; en person anger beloppet med motivering, utgångsläge 0, aldrig över det beräknade. Gäller alla avdragsgilla skillnader (bredare än beslutet, flaggat för konsulten).
- Bokförs bara efter bekräftelse, via BookVoucher (serie A, källa CLOSING, sista dagen), en gång per år, före resultatdispositionen; bekräftelsen jämför ett fingeravtryck av hela förslaget.
- Nästa år: "Hämta posterna från föregående år" kopierar posterna okontrollerade; en tom lista som skulle återföra en befintlig skuld kräver ett uttryckligt kryss.
- Skatteförslaget (TaxProposal) räknar bort bara det belopp som den uppskjutna skatten själv bokade; manuell bokning på 894x spärrar som förut, även för K2.
- Kall granskning (2 P2, 5 P3) och två omkontroller, allt rättat. Hela sviten efter sammanslagning: 6 754 gröna, phpstan och pint rena.
Rule ids covered: S1-R4, R4.1–R4.4, R4.6; R4.5 som en persons belopp.
Public claim now allowed: inget nytt (ändringsloggen säger "för räkenskapsår som följer K3 (beta)").
Public claim still not allowed: "Årsredovisning enligt K3", "Kassaflödesanalys".
Open legal-verify items: H5 (hänvisningarna i 29.19 och 29.25); BAS 2240/1370/8940; kvittning enligt 29.32; 29.20 och 29.21 lämnas åt personen; beslutsdatum för skattesatser (`decided_on` saknas i rules.json, risk för felaktig spärr).
Follow-ups: koppla P4:s komponentregister till `BuildingCarryingAmounts`; visa beloppet på Bokslut → Regelverk (P11) som information; ingen checklistpunkt gör uppskjuten skatt obligatorisk ännu.
Human decisions needed: H5, H9, H10.
Next package: S1-P4 (granskas), S1-P11 (omkontroll), därefter S1-P12.

---

Package: CRM-affär → offert (lucka 1, sammanhängande flöde)
Status: done (CRM → Affärer, "Ny offert" på en öppen affär)
Evidence: `tests/Feature/Crm/DealQuoteLinkTest.php` (25 tester).
- "Ny offert" gör en offert med en rad från affärens namn och värde, eller från en offertmall, och kopplar den till affären. Order och faktura som följer offerten kopplas också, och förväljs när affären vinns ("Faktura (utkast)" visas).
- Momsen på offertraden följer samma regel som fakturan (`DefaultVat`): 0 när företaget inte är momsregistrerat, vid omvänd skattskyldighet och vid momsfri försäljning utomlands. Ett test jämför offertens och fakturans moms för varje typ av utlandsförsäljning.
- Bara öppna affärer ändras, och bara tomma kopplingar fylls. En andra "Ny offert" ersätter kopplingen och rensar den gamla offertens order och faktura; ett dubbelklick från ett inaktuellt kort gör högst en offert.
- Fast antal frågor på affärskortet, tenancy-test (egen mall med en annan företags affär ger 404).
- Kall granskning (1 hög, 3 medel, 3 låga) och en omkontroll; allt rättat, sista lilla felet (radfel i mallväljaren syntes inte) rättat av Lead. Hela sviten efter sammanslagning: 6 779 gröna, phpstan och pint rena.
Kända begränsningar: offertrader från en mall behåller mallens moms även för kunder med omvänd skattskyldighet (samma som offerter i övrigt; följs upp i kärnans offerter, SaveSalesDocument); offerter kan inte ha OSS-satser; `DefaultVat` och SaveDraftInvoice har samma villkor på två ställen (skyddas av testet).
Next package: S1-P11 (rättar NEW-1), S1-P4 (rättar granskningen), därefter S1-P12.

---

Package: S1-P11, Bokslut → Regelverk (K2 eller K3 per räkenskapsår, ADR-059)
Status: done (beta, `/bokslut/regelverk`)
Evidence: `tests/Feature/AnnualReport/K3/ClosingFrameworkReviewTest.php`, `tests/Feature/AnnualReport/K3/FrameworkChangeChainTest.php` (granskarens fem kedjetester), övriga K3-tester.
- Sidan går igenom K2 1.1–1.1C för ett räkenskapsår och visar resultatet innan något sparas: får använda K2, måste använda K3, eller uppgifter saknas (blockerar aldrig).
- Byte till K2 prövas för valt år och alla senare år inom låset; ett senare år bedöms som om året före redan är K2, så ett år som bara kräver K3 för att året före är K3 hindrar inte bytet.
- Okänt undantag i 1.1C ger "uppgifter saknas", aldrig "måste använda K3". Bekräftelsen av K2-villkoren i bokslutet spärras bara när året måste använda K3.
- Svaren sparas alltid (även av redovisningskonsulten); bara byte till K2 kan spärras.
- Kall granskning (1 P1, flera P2/P3), två omkontroller; allt rättat. Instabila `JsonDumpWriterTest` (letade efter "1212" som id:n också kan innehålla) rättad på samma gren. Hela sviten efter sammanslagning: 6 830 gröna, phpstan och pint rena.
Public claim now allowed: inget nytt. Public claim still not allowed: "Årsredovisning enligt K3", "Kassaflödesanalys".
Open legal-verify items: 1.1B b "färdigställd" årsredovisning; 1.1A b, c och f frågas i stället för att läsas ur data.
Follow-ups: visa uppskjuten skatt (S1-P5) som information på Regelverk.
Next package: S1-P4 (sista regeln: inget byte till K2 efter komponentuppdelning), därefter S1-P12.

---

Package: ADR-071, tillverkning, inköpsordrar och kundorder (plan)
Status: queued, sist i den prioriterade ordningen nedan (ägaren 2026-11-08: byggs som moduler, men först när punkterna före är klara)
Evidence: `docs/adr/ADR-071-manufacturing-purchase-orders-and-customer-ordering.md`, färdplanen (`stycklistor-och-tillverkning`, `inkopsorder`, `produktionsterminal`, `orderportal-for-kunder`).
Byggordning, varje steg med regelunderlag där bokföring eller personuppgifter berörs, tester först, kall granskning och omkontroll före sammanslagning:
1. Inköpsordrar i lagermodulen (utkast, förslag från beställningspunkt, PDF och mejl, inleverans mot order, avstämning mot leverantörsfaktura).
2. Modulen Tillverkning: stycklistor i flera nivåer med versioner, arbetssteg med timkostnad, orderns egen stycklista, intern kalkyl och marginal på offert och order.
3. Materialkoll för hela antalet och inköpsförslag per leverantör från en order.
4. Tillverkningsordrar, reservationer och lagerrörelserna "Uttag till tillverkning" och "Inleverans från tillverkning". Väntar på regelbladet `docs/specs/rules/tillverkning.md` (ÅRL 4:9, K2, K3, BAS) och redovisningskontrollen.
5. Verkstadsterminalen och analys per produkt och arbetssteg.
6. Kunder lägger order i kundportalen (status "Inkommen", granskning, bekräftelse).
7. Preliminärt leveransdatum ur material, kö och historik.
8. Analys per person, bara efter regelbladet `docs/specs/rules/produktionsuppfoljning.md` (GDPR, MBL) och juristens svar.
Next package: inget här förrän punkt 1–10 i den prioriterade ordningen är klara. Ett påbörjat utkast stoppades 2026-11-08; arbetet börjar om från ADR-071 när det är dags.

---

Package: S1-P4, komponentavskrivning för K3 (ADR-059)
Status: done (beta, Anläggningsregister → Dela upp i komponenter)
Evidence: `tests/Feature/Assets/ComponentsTest.php`, `tests/Feature/Assets/ComponentsReviewTest.php`, `tests/Unit/Assets/ComponentSplitTest.php`, `tests/Feature/AnnualReport/K3/ComponentScheduleFixtureTest.php`, `tests/Tenancy/FixedAssetComponentTenancyTest.php`.
- En tillgång i ett K3-år kan delas upp i komponenter (mark, stomme, tak, installationer m.m.) med egna nyttjandeperioder. Restvärde och total nyttjandeperiod föreslås, och kontot för en komponent ska ligga i 1100–1299.
- Uppdelningen kräver att registrets avskrivningar är bokförda fram till uppdelningsdagen; låst period och stängt år vägras. Har inget bokförts i registret ges rätt råd beroende på om historiken finns utanför registret.
- Byte till K2 eller K1 vägras för år där en aktiv komponent (utom mark) skrivs av. Uppdelning och byte av regelverk låser alla berörda år mot varandra.
- Kall granskning (flera P2), två omkontroller; allt rättat. Hela sviten efter sammanslagning: 6 901 gröna, phpstan och pint rena.
Public claim now allowed: inget nytt. Public claim still not allowed: "Årsredovisning enligt K3", "Kassaflödesanalys".
Follow-ups: koppla registret till uppskjuten skatt på byggnader (S1-P5, `BuildingCarryingAmounts`); omräknade jämförelsetal för komponenter i S1-P12.
Next package: S1-P12 (övergång K2 → K3).

---

Package: Körjournal och kvitto i mobilen (prioritet 3, ADR-072)
Status: done (Min sida → Körjournal, Bokföring → Körjournal, Inkorg → Fota kvitto; avstängt tills företaget slår på det)
Evidence: `tests/Feature/Mileage/*`, `tests/Feature/Inbox/ReceiptUploadTest.php`, `tests/Tenancy/MileageTenancyTest.php`.
- Anställda skriver in resor på Min sida och skickar en månad som milersättning; den godkänns under Lön → Ansökningar och betalas med lönen. Skattefri milersättning för förmånsbil bara i förarens egen förmånsbil; poolbil och annans förmånsbil blir skattepliktig lön.
- Varje resa prissätts efter reglerna för det år den kördes. 2027 års belopp (2,50 kr/km egen bil, 0,95/1,20 kr/km förmånsbil) följer IL 12 kap. 5 §. Ruta 050 kryssas även för förmånsbil.
- Rättelser prissätts som raden de rättar; en betald eller bokförd resa kan inte ändras (databasspärr). Ägaren till en enskild firma får ett verifikationsutkast (debet valt kostnadskonto, kredit 2018).
- Fota kvitto: kvittot går till inkorgen och kopplas en gång till verifikationen; inget bokförs före godkännande. Ingen GPS.
- Kall granskning (1 P1, 6 P2, flera P3) och omkontroll; allt rättat, även omkontrollens tre P3. Rättat i regelbladet efter citatkontroll: KJ-R13 och momshänvisningen.
Open legal-verify items: L4, L6, L8/L9 (konto för ägarens avdrag), L12–L16, prissättning efter resans år.
Next package: Arbetsorder och ÄTA (prioritet 5) när signeringsflytten i kundportalens gren är granskad; aktieboken (prioritet 2) när granskningen är klar.

---

Package: Arbetsorder och ÄTA (prioritet 5, ADR-074)
Status: done (modul Arbetsorder, `/arbetsorder`; på väg på startsidan tills en riktig skärmbild finns)
Evidence: `tests/Feature/WorkOrders/*`, `tests/Feature/Invoicing/TaxReductionWorkDetailsTest.php`, `tests/Feature/Signing/*`, `tests/Tenancy/WorkOrdersTenancyTest.php`.
- Arbetsorder med tid och material som aldrig ändras (motpost vid fel), lageruttag och vidarefakturering av en leverantörsfakturarad en gång; fakturaunderlag blir fakturautkast.
- ROT och RUT bara på arbete, arbetade timmar och typ av arbete på fakturan, flera köpare inom var sitt tak; en kreditfaktura återför varje köpares eget avdrag. Varje faktura tar de timmar som inte redovisats på en tidigare faktura för samma arbetsorder. Personnummer skrivs bara ut på fakturor utfärdade från denna version.
- ÄTA med pris innan arbetet, låst när det skickas, godkänns via länk eller på plats med kod till kundens egen e-post; muntligt godkännande och arbete utan svar (KtjL 8 §) sparar sin PDF. Utgångna ÄTA markeras av ett schemalagt jobb.
- Signeringen flyttad från CRM till kärnan (`app/Domain/Signing`); offertlänkar fungerar utan CRM, och länkar som stängdes när CRM var av spärras vid driftsättning. Integritetspolicy och biträdesavtal version 1.7 (gäller 2027-01-18).
- Bokslutssteget Pågående arbeten skapar bara verifikationsutkast.
- Kall granskning (2 P1, 5 P2, 10 P3), omkontroll och signeringsgranskning; allt rättat.
Open legal-verify items: L1–L16 i regelbladet, ROT-faktura utan nya timmar (HFL 9 § p. 4), personnummer på ROT-fakturan (L6).
Next package: aktiebok (prioritet 2), kök (prioritet 4), kundportal (prioritet 6) när deras granskningar är klara.

---

Package: Aktiebok och styrelserum (prioritet 2, ADR-070)
Status: done (modul för aktiebolag, beta; kan bara slås på när `NONOX_REGISTER_HASH_KEY` finns på servern)
Evidence: `tests/Feature/Boardroom/*`, `tests/Tenancy/TenancyIsolationTest.php`.
- Aktieboken som en händelselogg som bara kan skrivas till (databasspärr), med löpnummer och hashkedja där person- och id-nummer bara ingår som HMAC med en egen nyckel; `share-register:verify` varje natt. Varje händelse prövas mot hela historiken och vid varje datum då aktieboken ändras.
- Fullständig aktiebok som granskningsexemplar (5:10) och en frivillig kopia utan personnummer; förbehåll ur bolagsordningen skrivs ut. Jämförelse mot 2081 utan bokföring.
- Stämmor och styrelsemöten med dagordning (låst numrering efter kallelse), kallelsedatum som råd, protokoll "Godkänt i NONOX" låsta som PDF med SHA-256, justerare enligt 7:48 och 8:24, röstlängd i stämmoprotokollet. Byrå får föra boken först med registrerat bemyndigande (5:9).
- Kall granskning (5 P2, 9 P3), omkontroll; allt rättat.
Open legal-verify items: L1–L10 i regelbladet, 2082 för oregistrerat aktiekapital, omvänd split med rest.
Follow-ups: samma HMAC-skydd för personalliggarens hashkedja (i drift; kräver versionerad övergång).

---

Package: Recept och svinn, modulen Kök (prioritet 4, ADR-073)
Status: done (modul Kök, `/kok`)
Evidence: `tests/Feature/Kitchen/*`, `tests/Feature/Inventory/*`, `tests/Tenancy/KitchenTenancyTest.php`.
- Gemensam strukturmotor i lagret (versioner per datum, underrecept, loopspärr, spill), som tillverkningen (ADR-071) återanvänder; sparade versioner kan inte ändras (databasspärr).
- Lagerslag med eget kontopar; råvaror bokförs på 1410/4910 vid bokslut, och ett kontopar med saldo tas alltid med. 97 %-regeln bara för K2-år, avstängd från början.
- Recept, meny, svinn (även i skannern), avvikelser per lagerplats, personalmat som förslag till lönen med tak per måltid; sena måltider in i nästa öppna lönekörning samma år. Ingen verifikation per svinn eller måltid, ingen moms på personalmat.
- Kall granskning (1 P1, 8 P2, 10 P3), två omkontroller; allt rättat.
Open legal-verify items: L1–L11 i regelbladet, sen förmån i en senare månads AGI.

---

Package: Kundportal (prioritet 6, ADR-075)
Status: done men spärrad (`NONOX_CUSTOMER_PORTAL`) tills juristen svarat på L1, L2, L4 och L5
Evidence: `tests/Feature/Portal/*`, `tests/Feature/Invoicing/IssuedInvoicePdfTest.php`, `tests/Feature/Signing/*`, `tests/Tenancy/PortalTenancyTest.php`.
- Egen inloggning för kundens kontakter (egen guard och cookie, kod per målgrupp, inbjudan med länk och kod), allt avgränsat till företag och kund.
- Fakturor, krediteringar, påminnelser, kontoutdrag, betalningsuppgifter, "Jag har betalat", frågor och bestridanden med bilagor, offerter som godkänns med samma bevis som signering.
- Fakturans PDF sparas när den utfärdas eller först behövs och används överallt. Signeringen ligger i kärnan.
- Kall granskning (4 P2, 12 P3), två omkontroller; allt rättat. Portalen kan inte slås på med synkron kö.

---

Package: Statussida och säkerhet (prioritet 9, ADR-078)
Status: done (`/status`, `/.well-known/security.txt`; säkerhetspolicyn dold tills `NONOX_SECURITY_POLICY_PUBLISHED` slås på efter juristens granskning)
Evidence: `tests/Feature/Status/*`, `tests/Feature/Hq/HqStatusIncidentsTest.php`.
- Publik status för appen, databasen, kön, schemalagda jobb och integritetskontrollen (bara "har körts"), bank och Peppol efter globala signaler; driftstörningar under /hq.
- security.txt enligt RFC 9116 med utgångsdatum 364 dagar efter bekräftelse.
- Kall granskning (2 P1, 7 P2, 6 P3), två omkontroller; allt rättat.
Follow-ups: koppla `ledger:verify`-larmet till mejl eller Nightwatch på nonox.app; backupens heartbeat.

---

Package: Prova utan att registrera (prioritet 8, ADR-077)
Status: done men avstängd (`demo.enabled` av överallt); påslag i produktion kräver demodatabas, köarbetare och ägarens ja
Evidence: `tests/Feature/Demo/*`, `tests/Feature/DemoRebuild/*`.
- Ägarens beslut: demon körs i en egen databas (`<huvuddatabas>_demo`, samma server). Produktionsdatabasens spärrar har inga undantag.
- En besökare får ett eget demoföretag i två timmar; allt utåt (mejl, HTTP, Peppol, bank, betalfiler, API-nycklar, AI) är spärrat, demofiler har egna mappar, ingen IP-adress sparas. Demodatabasen byggs om i stället för att rader raderas, bara när ingen demo pågår.
- Kall granskning i två omgångar (5 P1 i första designen, 5 P1 i den nya), omkontroller; allt rättat.
Driftsättning: `docs/drift/demodatabasen.md` (migrering med `--database=demo` vid varje deploy, `queue:work demo`, TRUSTED_PROXIES).

---

Package: Flytt från fler program (prioritet 7, ADR-076)
Status: done (`/bokforing/las-in-uppgifter`; flyttguiderna per program dolda tills juristen granskat dem)
Evidence: `tests/Feature/Import/*`, `tests/Tenancy/RegisterImportTenancyTest.php`.
- Kunder, leverantörer och artiklar från CSV eller Excel med egen kolumnkoppling och mallar (Spiris, Bokio delvis); kontroller av org-/personnummer, bankgiro och plusgiro; dubbletter hoppas över och samma fil kan köras igen.
- Obetalda fakturor läses in utan verifikation, behåller sitt gamla nummer ("Faktura X (tidigare program)"), kan inte skickas eller få NONOX-PDF och stäms av mot 1510/2440 inklusive NONOX egna öppna fakturor. Betalning matchas på gammalt OCR eller nummer; betalfiler får unika id per fil och plats.
- Underlag i ZIP med kontroller mot farliga sökvägar och filer. Nytt paket: openspout/openspout (MIT).
- Kall granskning (1 P1, 7 P2), tre omkontroller; allt rättat.
Open legal-verify items: obetalda fakturor för företag med kontantmetoden (spärrat), moms vid bortskrivning.

---

Package: Egna moduler, steg 1–3 (prioritet 10, ADR-079)
Status: done (koden); omställningen av nonox.app till separata databasanvändare väntar på ägarens beslut om separat webbanvändare och ett underhållsfönster
Evidence: `tests/Feature/Security/*`, `tests/Feature/Modules/ModuleRegistryHardeningTest.php`.
- Modulregistret: en modul kan inte skriva över en annan eller ta kärnans behörigheter och roller; kontrollen görs innan något startar; tredjepartsmoduler heter `leverantör.namn`.
- Databasroller (av tills `DB_MIGRATION_USERNAME` sätts): ägare för migreringar, appanvändare utan rätt att ändra tabeller eller spärrar, läsanvändare. Rättighetsbeslut för alla 280 tabeller. Spärrfunktionerna låses till `public, pg_temp` efter varje migrering. Signerade offerter, personalliggarens poster inom lagringstiden och signeringsbevis kan inte raderas i databasen.
- Runbook `docs/drift/databasroller.md`: kräver att PHP-FPM, kö och schemaläggare körs som en egen användare utan skrivrätt till koden.
- Kall granskning i fyra omgångar; allt rättat. Säkerhetshålen med tillfälliga tabeller och utfärdade fakturor som blev utkast stängdes och driftsattes separat (0.119).
Follow-ups: steg 4–10 (appar, SDK) väntar på ägarens frågor 1–4 och 10; spärrar på `fiscal_years`, låsta perioder och nummerräknare.

---

Package: S1-P12, övergång från K2 till K3 (ADR-059)
Status: done (beta, Bokslut → Övergång till K3)
Evidence: `tests/Feature/AnnualReport/K3/K3TransitionTest.php`, `tests/Feature/AnnualReport/K3/K3TransitionReliefTest.php`, `tests/Tenancy/K3TransitionTenancyTest.php`, fixture `tests/Fixtures/s1/f-s1-b/`.
- För det första K3-året läggs skillnaderna mot K2 upp (uppskjuten skatt, avsättningar m.m.); avstämningen av eget kapital och texten om jämförbarheten går till årsredovisningen. Efter bekräftelse bokförs de en gång på årets första dag mot balanserad vinst (källa `K3_TRANSITION`); K2-året ändras inte.
- Omräkningar som K3 förbjuder vid övergången vägras; lättnadsregeln för uppskjuten skatt kräver ett skäl och redovisas alltid. En helt återförd övergång kan ogiltigförklaras, bara i sitt eget öppna år.
- Övergångsraden kan inte raderas och förslagets rader låses när övergången bokförs (databasspärr + rättighetsbeslut).
- Redovisningskontroll, kall granskning och omkontroller; allt rättat. Hela sviten efter sammanslagning: 8 183 gröna (det enda röda var en omigrerad demodatabas i testmiljön, 80/80 gröna efter migrering), phpstan och pint rena.
Public claim now allowed: inget nytt. Public claim still not allowed: "Årsredovisning enligt K3", "Kassaflödesanalys".
Next package: S1-P9, S1-P10, S1-P13, S1-P14.

---

Package: NONOX SaaS, steg 1 (prioritet 12, ADR-080)
Status: done (modul NONOX SaaS, `/aterkommande-intakter`; avstängd tills företaget slår på den; Stripe är steg 2)
Evidence: `tests/Unit/Saas/*`, `tests/Feature/Saas/*`, `tests/Tenancy/SaasTenancyTest.php`.
- MRR, ARR, månadens brygga (ny, utökning, minskning, paus, churn, återaktivering, valuta, källa av eller på), NRR/GRR, kohorter och ARPA ur avtalsfakturering och CRM-avtal. Bryggan går jämnt upp på öret per kund och månad.
- Versioner, rättelser och stängda månader är append-only i databasen; en stängd månad rättas bara i första öppna månad. `saas:verify` räknar om stängda månader varje natt. Ingen fritext i raderna som inte kan raderas; texterna hämtas från källan när sidan visas.
- "Gäller från" på avtalsfakturering; framtida ändringar, flyttade datum och avslut av pausade avtal versionsförs rätt. Möjlig dubbelräkning (CRM-avtal + avtalsfakturering utan koppling) visas under Källor och kan markeras som separata avtal.
- Kall granskning (1 P1, 6 P2, 6 P3) och fyra omkontroller med nya fynd varje gång; allt rättat. Hela sviten efter sammanslagning: 8 298 gröna; de 21 röda var den kända låsningen i databasrollernas testharness, 39/39 gröna när filerna körs ensamma. phpstan och pint rena.
Open legal-verify items: GDPR-avvägning för modulen, lagringstid för raderna, om biträdesavtalets ändamålslista ska nämna återkommande intäkter.
Follow-ups: CRM `RenewAgreements` skriver ingen version vid förnyelse av icke-automatiska avtal; egen deadline-typ i Mina datum i stället för Bokslut; steg 2 (Stripe-import) måste göra alla externa anrop utanför ledger-låset.
Next package: steg 2, Stripe i NONOX Connect (läsnyckel), därefter steg 3a (utbetalningar och avgifter).

---

Package: Dokumentationen ikapp (kö 23)
Status: done 2026-11-16 (`docs/q23-docs-catch-up`, b12a0eae och 405031c8)
Evidence: `tests/Feature/ManualTest.php`, `tests/Feature/LandingPageTest.php`, `tests/Feature/ChangelogTest.php`, `tests/Feature/IndustryPagesTest.php`.
- En genomgång av allt som skickats sedan 2026-10-25 mot manual, guider, ändringslogg, funktionslista, startsidans kort, README och färdplan. Ändringsloggen och startsidans kort var redan ikapp.
- Rättat: organisationsnummeruppslaget beskrivs med NONOX eget företagsregister först (funktionslistan, README och installationsavsnittet); manualens modulsida listar alla 18 moduler med beroenden och tillgänglighet (Aktiebok och Kundportal kommer snart); NONOX API-artikeln har ett avsnitt om Stripe; agentguidens modulnycklar och ADR-förteckning till ADR-080.
- Kall granskning: inga P1, fem P2 och sex P3, alla rättade utom en som inte gick att kontrollera i repot och kontrollerades i prod (registret påslaget med 1,17 miljoner rader, inga Bolagsverket-uppgifter, ingen nyckel till aktiebokens hashkedja).
- Ägarens beslut 2026-11-16 på de tre bedömningsfrågorna, genomförda (`docs/q23-owner-decisions`): jämförelsens stycklisterad utökad till hela tillverkningen (ingen ny rad), körjournalen nämns i resekorten för konsulter och hantverkare (inga nya kort), och systemdokumentationen 0.133 har avsnitt 5p om Återkommande intäkter. Kall granskning: två P2 i 5p (fel källmodul, fel beskrivning av gallringen av Stripe-data) och sju mindre, alla rättade.
Open legal-verify items: inga.
Next package: inget kvar i kön före kö 24 (byggd); 2026-11-18 juridisk version 1.9 för villkor och biträdesavtal.

---

Package: Aktuella bilder i manualen (kö 14)
Status: done 2026-11-16, driftsatt (7319a93a)
Evidence: `tests/Feature/ManualTest.php`, `tests/Feature/ChangelogTest.php`; hela sviten 9 535 gröna, phpstan och pint rena.
- Alla skärmbilder i `docs/manual/skarmbilder.yaml` är tagna om från en ny demodatabas och jämförda mot de gamla bild för bild; 210 bilder ändrades, Företagsguiden först (den gamla visade "1 januari 2027", äldre meny och färre steg). Min startplan har fått en egen bild.
- Rättat på vägen: demons avtalspremieregler (novemberlönen räknades inte), tillverkningsdemon planerar från arbetsdagens början med frånvaron på sista lackeringen (avvikelsesidan var tom), relativa datum (`@…`) i skärmbildslistan, sessionStorage rensas per bild (chattpanelen följde med), inleveransbilden klickar radens Ta emot. CalendarFeedTest fick ett fast företagsnamn (faker-namn med "Anna" gav ett slumpfel i CI).
- Kall granskning CLEAR TO MERGE; anmärkningarna rättade.
Open legal-verify items: inga.
Next package: kö 23, dokumentationen ikapp.

---

Package: NONOX SaaS, steg 2, Stripe i NONOX Connect (läsnyckel) (prioritet 12, ADR-080 §7, tillägg 2026-11-15)
Status: done 2026-11-16, sammanslagen och driftsatt men avstängd på nonox.app (brytaren i /hq slås på när biträdesavtalet 1.9 gäller, tidigast 2027-01-18). Kall granskning CLEAR TO MERGE efter rättningar 05d8e444 och 58a72570; juristens texter i ändringslogg, färdplan och /hq.
Evidence: `tests/Unit/Saas/StripeDomainTest.php`, `tests/Feature/Saas/StripeConnectTest.php`, `tests/Feature/Saas/StripeSyncTest.php`, `tests/Feature/Saas/StripeWebhookTest.php`, `tests/Feature/Saas/StripeReviewTest.php`, `tests/Feature/Saas/StripeRecheckTest.php`, `tests/Tenancy/StripeTenancyTest.php`.
- Omgranskning: en inläsning som pågår stannar när kopplingen avslutas, nyckeln byts eller Stripe stängs av i /hq (kontroll före varje anrop och under radlåset före varje skrivning); en kund som raderats i Stripe raderas också i NONOX; kunderna i Stripe, radering och registerutdrag syns även när Stripe är avstängt; registerutdraget tar med prenumerationerna.
- `/aterkommande-intakter/stripe`: Stripe i NONOX Connect med priset på två rader (0 kr + 10 % = 0 kr), kopplingen med en begränsad läsnyckel (sk_/pk_ vägras, saknade läsbehörigheter namnges, nyckeln krypterad och bara de fyra sista tecknen i klartext), byt nyckel, koppla från, valfri webhook och inläsningsloggen.
- Import av kunder, produkter, priser, kuponger och prenumerationer, sedan händelser med tre dagars överlapp; varje hämtning görs före den korta transaktionen som skriver och tar ledger-låset. Återupptas från sidan där den stannade; 429/5xx försöks igen med backoff; 401 avslutar kopplingen och meddelar.
- Prenumerationer blir STRIPE_SUBSCRIPTION-versioner (en per ändring, samma versioner i vilken ordning händelserna än kommer). Nolldecimalvalutor räknas om rätt. En Stripe-kund som inte är kopplad räknas som egen kund och en senare koppling bokas som rättelse; stängda månader ändras inte.
- Kundmatchning: kundnummer i metadata och momsnummer kopplar (granskas), e-post och namn föreslår; Skapa kund. Webhook med Stripe-signatur och 404 för allt som skulle avslöja ett företag; A:s token når aldrig B.
- Ingen bokföring ändras (systemdokumentationen orörd), inget API (OpenAPI orört). Manualartikeln `fakturering/stripe-i-aterkommande-intakter` med två skärmbilder från demodata (konsultbolagets påhittade Stripe-konto, som saknar nyckel och aldrig anropar Stripe), ändringslogg, färdplan, README, GDPR-dokumenten.
- Hela sviten (PGTZ=UTC): 9 450 gröna, 1 röd (deadlock i `DatabaseGrantsTest`, den kända låsningen i databasrollernas testharness; 21/21 gröna ensam), 8 todos, 6 hoppade. phpstan nivå 8 inga fel, pint grönt, `npm test` 116 gröna.
Open legal-verify items: intresseavvägningen för att läsa Stripe-kunder (art. 6.1 f), om biträdesavtalets ändamål täcker det, information till Stripe-kunderna (art. 14), om integritetspolicyn ska få en version för Stripe; behörighetsnamnen i Stripes nyckelformulär (verifieras med en testnyckel).
- Granskningsrättelser (säkerhet och juridik): installationens brytare **Stripe i NONOX Connect** i /hq, av från början (allt utom frånkoppling, registerutdrag och radering står still medan den är av); en nyckel som byttes revokeras aldrig av en gammal körning (key_version); radering, anonymisering och borttagning i Stripe töms och läses inte in igen (erased_at), raderar de hämtade prenumerationerna och ger registerutdrag; bara de skatte-id som matchningen använder sparas; sidans listor sidindelade; webhooken begränsas också per adress.
Owner decisions: om NONOX Connect-brytaren är företagets (byggd så) eller driftbolagets på /hq; när biträdesavtalet nämner NONOX SaaS och Stripe så att brytaren i /hq kan slås på för den drivna tjänsten.
Next package: kö 14, aktuella bilder i manualen (först Företagsguiden). Steg 3a, Stripes utbetalningar och avgifter, väntar på L-svaren och biträdesavtalet 1.9.

---

Package: S1-P9, noter och förvaltningsberättelse för K3 (mindre AB) (ADR-059)
Status: done (beta, Bokslut → Årsredovisning)
Evidence: `tests/Feature/AnnualReport/K3/K3NotesTest.php`, `K3NotesFixtureTest.php`, `K3NoteOverridesTest.php`, `K3ManagementReportTest.php`.
- Noterna 1–27 för ett mindre aktiebolag genereras ur data i den ordning K3 8.2 anger, med not 1 om ÅRL och K3, tillämpade principer, avskrivning och komponenter samt skatt.
- Egna formuleringar (överstyrningar) ersätter bara ordalydelsen, märks som överstyrda och blir inaktuella när bokföringen ändras. Bok- och faktafrågor kan inte överstyras.
- Förvaltningsberättelsen byggs enligt K3 3.7 för ett mindre företag. Ägare över 10 % lagras utan personnummer och födelseår: bara namn, andel och eventuellt organisations- eller utländskt registreringsnummer skrivs ut.
- Frågorna (anställda, väsentligt fel rättat i efterhand, utdelning över fritt eget kapital, förändringar i verksamheten) ställs i bokslutet; ett företag utan anställda svarar "inga anställda".
- Kall granskning i tre omgångar; allt rättat. Hela sviten efter sammanslagning: 8 440 gröna, 0 röda (6 hoppade, 8 todos), phpstan och pint rena.
Open legal-verify items: se `docs/specs/rules/s1.md` (noterna för K3, bl.a. gränsvärden och formuleringar som juristen ska bekräfta).
Public claim now allowed: inget nytt. Public claim still not allowed: "Årsredovisning enligt K3".
Next package: S1-P10.

---

Package: Onboarding efter godkännande i kön (prioritet 15, ADR-038)
Status: done (kön, `/kom-igang`, Kom igång-listan och /hq)
Evidence: `tests/Feature/Onboarding/*`, `tests/Feature/Waitlist/*`, `tests/Feature/Hq/*`, `tests/Tenancy`.
- Personligt välkomstmejl utifrån svaren i kön (tidigare program, bransch, anställda), förifyllt `/kom-igang`, Kom igång-listan anpassad efter bransch och program och modulförslag per bransch med skäl.
- Högst två uppföljningsmejl (ingen inloggning efter 2 dagar, inget inflyttat efter 5 dagar) med avregistrering som fungerar utan förfrågningsdata; en uppsättning mejl per användare; den tidigast godkända posten styr förifyllning och lista; neutral avsändare.
- /hq visar hur långt varje godkänd användare har kommit.
- Granskning och omkontroller; allt rättat. Juridiska sidor version 1.8, ikraft 2027-01-18 oförändrat.
- Ägaren godkände mejlen 2026-11-10. `WAITLIST_REPLY_TO` och signaturen är redan satta i produktionens env.
- Efter driftsättning: klicka på en riktig avregistreringslänk på nonox.app och kontrollera att den fungerar.
Open legal-verify items: den juridiska bedömningen av uppföljningsmejlen (berättigat intresse och avregistrering) enligt integritetspolicyn.
Next package: enligt prioritetslistan.

---

Package: S1-P10, förhandsversion (beta) av årsredovisningen för mindre aktiebolag med K3 (ADR-059)
Status: done (beta, Bokslut → Årsredovisning)
Evidence: `tests/Feature/AnnualReport/K3/K3AnnualReportDocumentTest.php`, `tests/Tenancy/K3AnnualReportTenancyTest.php`, `tests/Fixtures/s1/f-s1-b/document/` (expected.json och hela HTML:en), `tests/Feature/AnnualReport/K3GuardTest.php`.
- Ett räkenskapsår som följer K3 får förvaltningsberättelse, resultat- och balansräkning i K3:s uppställning, rapport över förändringar i eget kapital, eventuell kassaflödesanalys, noter, underskrifter och fastställelseintyg i ordningen i K3 3.10, i hela kronor. Första K3-året visar K2-året som jämförelse utan omräkning, med not om jämförbarhet.
- K3 helt eller inte alls: allt NONOX inte stöder nekar hela årsredovisningen med regelns id (kapitel 12, aktiveringsmodellen, leasing i balansräkningen, större företag, ekonomisk förening, storlek som inte går att avgöra, obokad övergång m.fl.). Frågor ger ett utkast; PDF:en görs när alla är besvarade.
- Egen formulering av en not märks i förhandsvisningen och som inaktuell när bokföringen ändras; PDF:en skriver bara texten. Sidan har Uppgifter för K3 och listan över noter.
- K2-dokumentet och K2-golden-filerna är oförändrade; iXBRL görs bara för K2. Demoföretaget Verkstadshuset Demo AB (K3DemoSeeder) för manualens skärmbilder.
Open legal-verify items: hela dokumentet granskas av redovisningskonsulten (H10); kontona för aktiverad utveckling och fonden (H9); raden "varav uppskjuten skatt"; texternas belopp med ören.
- Follow-up: Registerförteckningen: läsare med reports:view ser nu ägare över 10 % och firmatecknare i årsredovisningen.
Public claim now allowed: inget nytt. Public claim still not allowed: "Årsredovisning enligt K3".
Next package: S1-P13 (större företag, efter H1), S1-P14 (prestanda).

---

Package: L1, Trä- och möbelavtalet (Träindustriavtalet), lönereglerna 2027 och mall för lönedata (prioritet 11, ADR-033 tillägg L1)
Status: done men spärrat (avtalsdata finns; lönekörningen stoppas för anställda på avtalet tills 2025 års text kan kontrolleras)
Evidence: `tests/Feature/Agreements/TraindustriavtaletTest.php`, `tests/Fixtures/agreements/payslips/tmf-gs-traindustri.json` (16 gyllene lönespecar), `tests/Unit/Planning/ObSplitterTest.php`, `tests/Feature/Payroll/PayrollFileTemplateTest.php`.
- Träindustriavtalet (TMF–GS, `tmf-gs-traindustri`) i två versioner: 2023–2025 ur avtalsboken på gsfacket.se (kan kontrolleras) och 2025–2027 med belopp ur Addas upphandlingsbilaga (sekundär, `unverified`, kan inte kontrolleras). Inget steg från 2026-04-01 hittat och inget gissat.
- Minimilöner, OB a–e (högsta gäller), övertid per dag med tillägg, mertid, skiftformstillägg, arbete utom verkstaden, helgdagslön för timavlönade, semester 12,96 % och 0,8 %, lägsta semesterlön, sjuklönens timvärde och karens, SAF-LO och Fora.
- Motorn: `ORE_PER_HOUR` med `plus_hourly_wage` och sju hjälpdagar i avtalskalendern. Inga konton eller verifikationer ändras. Systemdokumentation 0.130.
- Mall för CSV för löneunderlag från andra program (`/lon/flytt/mall/loneunderlag`, länken **Hämta mall för CSV** i lönekörningen).
- Lönereglerna 2027: alla nycklar täckta (värde, ej publicerat eller löpande); omkontroll 2026-11-10 utan nya publicerade värden (inkomstbasbeloppet, Skatteverkets belopp och premierna kommer i nov–dec).
- Hela sviten (PGTZ=UTC): 8 513 gröna, 60 röda som alla följde av den kända DatabaseRoles/Grants-flaken på demo-anslutningen och blev gröna vid omkörning; phpstan och pint rena.
Open legal-verify items: se `docs/avtal/traindustriavtalet.md` (läsningen av helgspannen, fridag enligt schema, komptid med tillägg, skiftformstillägg på OB, medeltimförtjänst, helgdagslönens innehåll, mertid 58,50 kr i ADDA25, OB-beloppen som ADDA25 anger gälla "from 1 april 2019" men som läses som 2025 års, giltigheten 2025–2027).
Next package: M1 enheter på artiklar.
Package: M1, enheter på artiklar (prioritet 11, ADR-071 §12)
Status: done (lager-, inköps- och försäljningsenhet per artikel, enhetslista per företag, omräkningar som exakta bråk)
Evidence: `tests/Unit/Units/UnitConverterTest.php`, `tests/Feature/Units/UnitsOfMeasureTest.php`, `tests/Fixtures/units/units-of-measure.json` (fixtur F-U1–F-U8), `tests/Tenancy/TenancyIsolationTest.php` (Unit).
- Enhetslistan (`units`) skapas med företaget och av migreringen; artiklar får lager-, inköps- och försäljningsenhet, `articles.unit` behåller texten som skrevs. Omräkningar från samma slags enhet är inbyggda, för trä och skivor räknas de fram ur materialets mått, övriga anges per artikel.
- Mängder förblir tusendelar av lagerenheten, avrundade halvt upp en gång vid inmatning; noll avvisas och mer än 0,5 % ändring varnar (visas i receptsparandet). Receptrader lagras i lagerenheten.
- Sidan Register → Artiklar → Enheter, enhetsavsnittet under Avancerad, manualartikeln `fakturering/enheter-pa-artiklar` med skärmbilder, ändringslogg och ADR-071 §12.8 "As built".
- Ingen bokföringsbeteende ändrat (värderingen och `value_ore` är orörda), så systemdokumentationen är oförändrad.
- Hela sviten: 8 605 gröna, 18 röda; röda är xlsx-tester (OpenSpout saknas i den lokala vendor-mappen) och databasrollernas testharness (känd låsning); grants-testerna är gröna när de körs ensamma efter registreringen av `units`. phpstan: bara de gamla OpenSpout-fynden. pint rent.
Open legal-verify items: Peppol-koder för löpmeter, förpackning (XPK) som enhetskod, dm², dl, cl, ml; om enhetstexten (t.ex. lpm) räcker enligt ML 17 kap. 24 §.
Follow-ups: skannern, rapporter, Kök svinn/avvikelse, etiketter och API:et visar fortfarande enhetstexten i stället för lagerenheten; 0,5 %-gränsen som företagsinställning; `value_ore` (kräver bokföringskontroll).
Next package: M2, stycklistor med arbetssteg.
Package: Prova utan att registrera för inloggade (kö 18)
Status: done
Evidence: `tests/Feature/Demo/DemoVisitorTest.php`.
- Knappen på startsidan visas också för inloggade (när demon är på). `GET /prova` för en inloggad visar en förklaring (egen gästsession, logga ut eller privat fönster, Till översikten) i stället för att omdirigera; `POST /prova` startar ingen demo. Demogäster behåller nuvarande beteende. Manualens steg 1 uppdaterad.
Next package: enligt prioritetslistan.
Package: Sammanslagning, integration/batch2 (S1-P14, M1, kö 18, 21, 19, 20)
Status: done (sex grenar sammanslagna i den ordningen; ingen push)
Evidence: hela sviten `PGTZ=UTC … php -d memory_limit=1G vendor/bin/pest`: 8 769 gröna, 2 röda, 8 todos, 6 hoppade över. De två röda (`Demo/DemoScheduleTest`, "only checks and does nothing when no demo has expired" och "does not touch the demos…") är den kända demoflaken; `tests/Feature/Demo` ensam: 83 gröna. phpstan inga fel, pint grönt, `npm test` 103 gröna, `npm run build` ok.
- Systemdokumentationen: versionen 0.131 (anläggningstillgång av flera inköp, kö 19) följer på 0.130; M1 och kö 21 ändrar inget bokföringsbeteende.
- `package-lock.json`: ett oavsiktligt namnbyte från assets-grenen återställt till main.
Follow-ups:
- S1-P14: P3, avreferera foreach-referensen i K3EquityStatement; notering om språkcachen; prestandatestet seedar långsamt, ungefär 395 s CI på main.
- Samma join finns kvar i LedgerReconciliation, ClosingChecklist, DeferredTaxProposal och YearResult.
- Hela sviten lämnar demoschemat tomt mitt i körningen (orsak till demoflaken), vilket behöver en egen ärende.
Next package: enligt prioritetslistan.

---

Package: M3, inköpsorder och inköpsförslag (ADR-071 §2, §5, §12)
Status: done (inköpsorder med versioner, PDF och utskick, inleverans mot ordern, avstämning mot leverantörsfakturan, inköpsförslag från beställningspunkter och öppna kundordrar)
Evidence: `tests/Feature/Inventory/PurchaseOrdersTest.php`, `tests/Feature/Inventory/PurchaseOrderPagesTest.php` (sidor och fast antal frågor), `tests/Tenancy/PurchaseOrderTenancyTest.php`, `tests/Tenancy/TenancyIsolationTest.php` (fyra nya modeller).
- Rader i valfri enhet som artikeln räknas om till, lagrade i lagerenheten med det inskrivna kvar; pris per radens enhet (F-U1, F-U1c, F-U5). En skickad order ändras bara som ny version; skickade versioner sparas och deras PDF kan öppnas igen.
- Skicka visar PDF och mottagare först; e-post i företagets namn med svarsadress, eller utskriven. Attestgräns per företag (Lager → Inställningar). Egen menysektion Beställningar så att attestanten når ordrarna utan att se lagret.
- Inleverans från ordern bockar av raderna; inget bokförs av ordern, inleveransen eller kopplingen till fakturan, så varorna bokförs en gång (med leverantörsfakturan). Systemdokumentationen oförändrad.
- Förlängningspunkt för M4: `PurchaseDemandSource`/`PurchaseDemandSources` (tillverkningsorderns komponenter registreras där).
- Manualartiklarna `lager/inkopsorder` och `lager/inkopsforslag` med skärmbilder från demobutiken, ändringslogg, README, landningssidan, ADR-071 "As built (M3)", GDPR-dokumenten och registerutdraget per leverantör.
Open legal-verify items: om en skickad inköpsorder är räkenskapsinformation (BFL 5 kap. 6 §), och därmed om de skickade versionerna (mottagare och leverantörens uppgifter i ögonblicksbilden) ska anonymiseras när en leverantör raderas, vilket i dag inte görs eftersom de bara kan läggas till; om den som skrev en order över attestgränsen får skicka den själv; bokföringskontrollen av `value_ore` (§12.4).
Next package: M2/M4 enligt prioritetslistan.

---

Package: Sammanslagning, integration/batch2 (M2, M3)
Status: done (M2 och M3 sammanslagna i den ordningen; ingen push)
Evidence: hela sviten `PGTZ=UTC … php -d memory_limit=1G vendor/bin/pest`: 8 922 gröna, 2 röda (båda `DemoScheduleTest`), 8 todos, 6 skipped. `DemoScheduleTest` ensam: 14 gröna; `tests/Feature/Demo` ensam: 82 gröna, 1 röd (samma demoflake mellan filer). phpstan nivå 8: inga fel. `pint --test`: godkänd. `npm test`: 103 gröna. `npm run build`: ok.
- Konflikter: `SalesDocumentRow` (både `HasRegisterUnit` och `asInput`-aliaset behålls), ADR-071 (båda "As built"-avsnitten), andringslogg, lang/en.json och lang/sv.json (union, validerade som JSON), status.
- Systemdokumentationen oförändrad (0.131); `package-lock.json` utan ändring.
Follow-ups:
- M2 P2: skyddet mot byte av lagerenhet missar radkopiornas rader och utdata.
- M2 P3: reservkostnad för delmontage, ett 500 när nästlingen går djupare än 12 nivåer, byte av radens artikel mot dess kopia.
- M3, ägarens val: ett reviderat osänt utkast ändrar redan den öppna inleveransen.
- M3 legal-verify: skickade inköpsordrars versioner anonymiseras inte.
Next package: enligt prioritetslistan.

---

Package: Sammanslagning, integration/batch2 (omgång 4)
Status: done (ingen push)
Evidence: `fix/demo-schedule-isolation` (f4d46269), `fix/m2-review-followups` (11fa13ba) och `docs/sync-launch` (76f56f4d) sammanslagna i den ordningen. Hela sviten `PGTZ=UTC … php -d memory_limit=1G vendor/bin/pest`: 8 930 gröna, 8 todos, 6 skipped, 0 röda (61 885 assertions). `grep -rl RefreshDatabase tests/` tom. phpstan (egen tmpDir): inga fel. `pint --test`: passed. `npm test`: 103 gröna. `npm run build`: ok, `public/build` ej incheckad.
- Konflikter: andringslogg.json (nyaste först, redigerad som text, `omrade` på stycklistor-skydd) och lang/en.json (union utan dubbletter). `package-lock.json` utan ändring; systemdokumentationen oförändrad (0.131).
Follow-ups: de från omgång M2/M3 gäller fortfarande.
Next package: enligt prioritetslistan.

---

Package: M5, verkstadsterminal, avvikelser och efterkalkyl (ADR-071 §7, §13.5)
Status: done (surfplatta som PWA med koppling, bilder och kod, tid på öppna tillverkningsorder, rättelse med ny rapport, väntande arbetssteg, efterkalkyl per produkt och arbetssteg); uppföljning per person är medvetet inte byggd
Evidence: `tests/Feature/Manufacturing/WorkshopTerminalTest.php` (koppling, kod, spärr, order, tid, rättelse, endast egna rapporter, append-only, väntar, fast antal frågor), `WorkshopAnalysisTest.php` (kalkyl mot utfall, spridning, utveckling, kö, väntar, fast antal frågor, läser aldrig personen), `WorkshopAdminTest.php` (inställningar, behörighet, foto med samtycke, gallring, registerutdrag), `tests/Tenancy/WorkshopTenancyTest.php`, `tests/Tenancy/TenancyIsolationTest.php` (fyra nya modeller), `tests/js/workshop-terminal.test.mjs`.
- Fyra nya tabeller med prefixet `workshop_`; `production_labour_entries` och `production_order_operations` är inte ändrade. Tiden skrivs som arbetsrad med källan TERMINAL och en egen rad med person, surfplatta och tidpunkt som bara får tappa personen efter 24 månader (trigger). Revisionsloggen har aldrig personen.
- Surfplattan är bara online: en rapport som inte kunde skickas visas inte som sparad. Inget bokförs; tiden blir orderns arbetskostnad och räknas som verklig tid vid färdigmelding.
- Från §13.5 finns väntande på material eller arbete med orsak. Skrot, överskridande med ny återstående tid och stoppad arbetsstation från terminalen hör till M6 (`production_deviations`) och är inte gjorda.
- Manualartiklarna `tillverkning/verkstadsterminal` och `tillverkning/efterkalkyl` med skärmbilder från Snickeri Norrby Demo AB (demodata i `WorkshopExtras`), ändringslogg, README, landningssidan, ADR-071 "As built (M5)", GDPR-dokumenten och registerutdrag per person. Terminalens egna skärmar finns inte som skärmbilder eftersom `manual:screenshots` loggar in som användare och terminalen kräver en kopplad surfplatta.
- Systemdokumentationen är inte ändrad: inget bokföringsbeteende utöver M4:s arbetsrader.
Follow-ups: `TenancyIsolationTest` ("lists every model") och `TranslationsTest` är röda tills M4:s egna modeller och texter är registrerade; `ManufacturingModule`, `ManufacturingServiceProvider`, `ManufacturingSettings` och `routes/web.php` har små tillägg som kan krocka med M4 och M6.
Open legal-verify items: berättigat intresse och information till personalen (art. 6.1 f, 13) och om medbestämmandelagens 11 och 19 §§ gäller för terminalen, även utan analys per person; om 24 månaders bevarande är för långt; fritexten i en väntande-orsak. Uppföljning per person (`per_person_analysis`) är spärrad tills en jurist svarat och byggs inte.
Next package: M6, planeringskalender.

---

Package: M4, tillverkningsorder med färdigvarulager (ADR-071 §8, §5)
Status: done (tillverkningsorder med egen kopia av stycklistan, status utkast → frisläppt → startad → färdig eller makulerad, uttag och mottagning i lagret, produkter i arbete vid bokslutet)
Evidence: `tests/Feature/Manufacturing/ProductionOrdersTest.php` (fixturerna F-M1–F-M6), `tests/Feature/Manufacturing/ProductionValuationTest.php` (F-V1–F-V3), `tests/Fixtures/manufacturing/production-orders.json`, `tests/Feature/Manufacturing/ProductionOrderPagesTest.php` (sidor och fast antal frågor), `tests/Tenancy/ProductionOrderTenancyTest.php`, `tests/Tenancy/TenancyIsolationTest.php` (fem nya modeller).
- Nya rörelsetyper `PRODUCTION_ISSUE` (komponenter ut till anskaffningsvärdet enligt FIFO eller vägt genomsnitt) och `PRODUCTION_RECEIPT` (färdiga produkter in till tillverkningskostnaden: material plus direkt arbete, omkostnader bara om företaget väljer det). Uttag och arbete i egna tabeller som bara kan läggas till.
- Ingen verifikation per order. Bokslutets lagervärdering tar med produkter i arbete på ett eget kontopar (1440/4940 från början) via den nya förlängningspunkten `StockValuationAdditions` i Lager. Systemdokumentation 0.132 (avsnitt 5o och 5j).
- Inköpsförslaget: frisläppta och startade order reserverar komponenterna (`ProductionOrderDemand`), och deras färdiga produkter räknas som på väg in (`PurchaseSupplySource`, ny).
- För M5/M6: `production_order_operations` (§13.8:s tabell) och `production_labour_entries` med källan TERMINAL för verkstadsterminalen.
- Sidorna under `/tillverkning/tillverkningsorder`, länk från kundorderns kalkylpanel, inställningar för omkostnader i lagervärdet och kontona för produkter i arbete. Manualartikeln `tillverkning/tillverkningsorder` med skärmbilder från Snickeri Norrby Demo AB, ändringslogg, README, landningssidan, ADR-071 "As built (M4)"; färdplanens punkt `stycklistor-och-tillverkning` är levererad och borttagen.
- Hela sviten (PGTZ=UTC): 8 965 gröna, 5 röda, 8 todos, 6 hoppade över. Den ena röda (modellistan i TenancyIsolationTest) är rättad och `tests/Tenancy/TenancyIsolationTest.php` är grön efteråt (2 359). De fyra andra (DemoScheduleTest ×2, DatabaseGrantsTest ×2) är kända flakes och gröna när de körs ensamma (35 gröna). phpstan inga fel, pint grönt, `npm test` grönt, `npm run build` ok.
Open legal-verify items: om K2 (BFNAR 2016:10 kap. 12, p. 12.10) och K3 (kap. 13) tillåter, kräver eller förbjuder indirekta kostnader i anskaffningsvärdet för egentillverkade varor; BAS-konton för produkter i arbete och färdiga varor (1440/1450) och förändringskontona (4940, 4950 eller 4970); om ÅRL 4 kap. 9 § godtar arbetsstegets standardtimkostnad; om 97-procentsregeln och lägsta värdets princip gäller produkter i arbete.
Next package: M5 verkstadsterminal.

---

Package: Sammanslagning, integration/batch2 (omgång 5: M4 tillverkningsorder)
Status: done (`feat/m4-production-orders` sammanslagen; ingen push)
Evidence: hela sviten `PGTZ=UTC … php -d memory_limit=1G vendor/bin/pest`: 9 021 gröna, 8 todos, 6 skipped, 1 röd (`DatabaseGrantsTest`, känd låsflake, grön ensam). Första körningen hade 90 röda i Demo, DemoRebuild och VoucherInterpretHintTest för att demodatabasen inte var migrerad (`migrate --database=demo`); efter migreringen gröna. phpstan, pint, `npm test` och `npm run build` rena. Sekretessgranskning av diffen utan fynd.
- Konflikter: andringslogg.json (nyaste först, `omrade` på alla poster), fardplan.json (posten om stycklistor och tillverkning är levererad och tas bort), lang/en.json (union) och status. Systemdokumentation 0.132, tabellen utan luckor.
Follow-ups:
- P3-1 avrundning: `max(0, …)` kan ge ungefär 1 öre för mycket när den avrundade enhetskostnaden överskjuter.
- Lager: vägra lagerrörelser daterade på eller före ett bokfört `StockValuation`-datum.
Next package: M5 verkstadsterminal.

---

Package: M6, planeringskalender för tillverkningen (ADR-071 §13)
Status: done på grenen `feat/m6-planning-calendar` (M4 b94594a3 sammanslagen in i grenen; ingen push)
Evidence: `tests/Unit/Manufacturing/PlanningSchedulerTest.php` (F-P0 till F-P6 och slotlistorna för F-P0 och F-P1), `tests/Unit/Manufacturing/PlanningSchedulerSpeedTest.php` (300 order × 8 steg × 20 resurser under två sekunder), `tests/Feature/Manufacturing/PlanningCalendarTest.php` (databasen ger F-P0, materialdatum från inköpsorder, frånvarofrågan läser aldrig typ eller anteckning, fast antal frågor), `tests/Feature/Manufacturing/PlanningActionsTest.php`, `tests/Feature/Manufacturing/PlanningPagesTest.php` (sidorna, Frånvarande, polling, behörigheter, fast antal frågor per vy), `tests/Tenancy/PlanningCalendarTenancyTest.php`.
- Deterministisk schemaläggning i minnet, resurser (arbetsstationer med stopp, kompetenser, egen arbetsvecka, övertid), planer som räknas om i ett unikt köat jobb per företag och varje natt, avvikelser med påverkan på leveranser, förslag som simuleras, Tänk om, låsningar och nytt leveransdatum till kunden först efter granskning.
- Frånvaro visas bara som "Frånvarande"; planen läser aldrig orsaken. GDPR-dokumenten uppdaterade.
- Manualen `tillverkning/planering` med skärmbilder från snickeridemon, landningssidan, README, ändringsloggen, färdplanen (posten flyttad till ändringsloggen) och ADR-071 "As built (M6)".
- Läsmodellen `PlanBoard` är till för M7 (storskärm i verkstaden).
Öppet för ägaren: kompetenser delas inte med Planering; bokförare får inte se kalendern (§1 mot §13.7); arbetstidsvarningar på förslaget om övertid; kopplingen från verkstadsterminalen (M5) till avvikelserna.
Open legal-verify items: de fyra i §13.7 (snävare krets för "Frånvarande", slutledning om hälsa, 24 månader, terminalen och dagens frånvaro).
Next package: M7 enligt prioritetslistan.

---

Package: Sammanslagning, integration/batch2 (omgång 6: M5 verkstadsterminal + M6 planeringskalender)
Status: done (`feat/m5-workshop-terminal` a32d170d och `feat/m6-planning-calendar` 9c23ad82 sammanslagna i den ordningen; ingen push)
Evidence: hela sviten `PGTZ=UTC … php -d memory_limit=1G vendor/bin/pest`: 9 322 gröna, 4 röda, 8 todos, 6 skipped (65 136 assertions). De fyra: `DatabaseGrantsTest` (2, känd deadlock, 21 gröna ensam) och `WorkshopTerminalTest` (2, 35 gröna ensam; föll under körningen då `npm run build` kördes samtidigt). `grep -rl RefreshDatabase tests/` tom. `pint --test` grön efter att importordningen i `ManufacturingServiceProvider` och `TenancyIsolationTest` rättats. `npm test`: 107 gröna. `npm run build`: ok.
- Konflikter: Manufacturing (`ManufacturingModule` behörigheter och meny, `ManufacturingServiceProvider`, `routes/web.php`: terminalen och planeringskalendern finns båda kvar), ADR-071 (alla "As built"- och granskningsavsnitt), andringslogg (nyaste först), fardplan (`produktionsterminal` och `planeringskalender-tillverkning` borttagna, `storskarm-verkstad` kvar), manualöversikten, lang/en.json och lang/sv.json (union, inga dubbletter), TenancyIsolationTest. Migreringarna har olika tidsstämplar. Systemdokumentationen oförändrad (0.131).
- phpstan nivå 8: tre fel, alla i M5:s `WorkshopAnalysis.php` (rad 103 `list<int>`, rad 178 `operation_id` kan saknas, rad 208 `selectRaw` literal-string). Inte rättade här.
- Demo-seed: "Arbetsorder: This action is unauthorized" och betalfilsmeddelandet är kända. Nytt: "Verkstadsterminal: Komponenter kan inte tas ut ... före 2026-11-10" (M4:s skydd mot bakdaterade uttag stoppar M5:s demodata i `WorkshopExtras`).
Follow-ups:
- M5: rensa #kod ur adressfältet efter kopplingen (`history.replaceState`); ge JS som läser fragmentet ett Node-test; personalliggarens kiosk skickar fortfarande ?kod= (`LocationsPage.php:175`, `kiosk.js:661`) med samma exponering i åtkomstloggen.
- M5: de tre phpstan-felen ovan; demodatan i `WorkshopExtras` måste datera uttagen efter lagrets senaste rörelse.
- M6: P1-testet kunde gå via `PayrollRuns` bokstavligt; M5-terminalen bör mata avvikelser via `PlanChanges::remaining`/`SaveDowntime`.
- Ägarbeslut (M6): rollen scheduler får `manufacturing:view` enligt ADR-071 §13.7, vilket visar stycklistor och timkostnader. Bekräfta.
Next package: M7 enligt prioritetslistan.


---

Package: M7, storskärm i verkstaden (ADR-071, färdplanens `storskarm-verkstad`)
Status: done och live (granskad CLEAR TO MERGE efter rättningar 93628382 och bb3f9190; hela sviten 9347 gröna med PGTZ=UTC, phpstan 0 fel)
Evidence: `tests/Feature/Manufacturing/WallScreenTest.php` (koppling per enhetstyp, dagens arbete, försenat, leveranser, väntar och stopp, inga namn/frånvaro/kunder/orsaker, fast antal frågor vid 10 och 100 order, behörigheter), `tests/Tenancy/WallScreenTenancyTest.php`, `tests/js/workshop-wall.test.mjs` (#kod läses ur fragmentet och tas bort ur adressen).
- `/verkstad/storskarm` för en tv på väggen: dagens planerade arbete per tillverkningsorder, försenade order, det som är lovat de närmaste fem arbetsdagarna och det som väntar, står still eller har planerat stopp i dag. Läser M6:s `PlanBoard`; kopplas som M5:s surfplattor men som egen enhetstyp (`workshop_devices.kind`).
- Visar inga namn på personer, ingen frånvaro, inga kundnamn och inte väntande-orsakens fritext.
- Tillverkning → Storskärm med förhandsvisning (`manufacturing:view`) och koppling (`production:plan`). Manualartikeln `tillverkning/storskarm` med skärmbilder från snickeridemon, ändringslogg, README, startsidan, färdplanen (posten borttagen), ADR-071 "As built (M7)", registerförteckningen. Systemdokumentationen oförändrad.
Öppet för ägaren: kundnamn på skärmen som val per företag; färdiga order som väntar på leverans; en skärm per arbetsstation; fler än fem arbetsdagar framåt.
Open legal-verify items: om dagens arbetssteg med arbetsstation och klockslag i en mycket liten verkstad ändå kan kopplas till en namngiven person, och om det kräver information enligt art. 13 eller 19 § MBL.
Next package: branschsidan "Tillverkande företag".

---

Package: Demoföretagets arbetsorder och betalfiler (kö 22)
Status: done och live
Evidence: `tests/Feature/Demo/WorkOrdersDemoExtraTest.php`, `tests/Feature/Demo/PaymentFileDemoExtraTest.php`; seedning in i en tom databas utan fel (Snickeri Norrby Demo AB får 3 arbetsorder, Konsultbolaget en betalfil).
- `WorkOrdersExtras`: ägarens cachade `currentTeam` släpps före och efter företagsbytet, så behörighetskontrollen ser rätt företag.
- `PurchasesExtras` och `PayrollExtras`: demon anger `figuresReviewed` för sina påhittade betal- och lönefiler, som aldrig skickas någonstans. Spärren i koden är oförändrad.
Next package: branschsidan "Tillverkande företag".

---

Package: branschsidan "Tillverkande företag" (sista delen av kö 11, ADR-071)
Status: done och live (granskad CLEAR TO MERGE och juridiskt CLEAR efter rättningar d6a0187b och 635afd76; hela sviten 9355 gröna med PGTZ=UTC, phpstan 0 fel)
Evidence: `tests/Feature/IndustryPagesTest.php`, `tests/Unit/IndustryTest.php`, `tests/Unit/IndustryDemoDataTest.php`, `tests/Feature/Demo/CreateDemoTest.php` (tillverkningsdemon får plan, kompetenser och en kopplad storskärm).
- `/bokforing-for-tillverkande-foretag` med bara levande funktioner (M1–M7, lön, bokföring), inga priser i filen, åtta vanliga frågor; Träindustriavtalet bara under begränsningar (2025 från sekundär källa, steget 2026-04-01 saknas, bara arbetare); arbetsgivarens ansvar (art. 13, MBL 11 och 19 §§) för terminal och planering; lagervärdet till verklig timkostnad.
- `Industry::Manufacturing` med förslag i kom-igång, demoföretaget Möbelsnickeriet Ekebo Demo AB (påhittat), Företagsguidens artikel `branscher/tillverkande-foretag` (Beta tills mänsklig granskning), delningsbilder, ändringslogg.
- Alla branschsidor: "Kör du NONOX själv betalar du ingen licens, bara din egen drift" och "fri licens i egen drift" i stället för "kostar det ingenting"/"0 kr i egen drift" (juristens granskning, MFL 10 och 12 §§).
Open legal-verify items: i sidans `legal_verify` (Träindustriavtalet, MBL/GDPR för terminal och planering, indirekta kostnader och standardtimkostnad i lagervärdet, konsumentköplagen mot konsumenttjänstlagen, "Frånvarande" i planeringen, demomeningen).
Next package: kö 14 och resten av kön i ordning.

---

Package: Organisationsnummeruppslag från eget register (kö 24, ADR-035 och ADR-047)
Status: done (granskad CLEAR TO MERGE och juridiskt CLEAR efter rättningar eeed9f03, e6480d9d och 3265cbc0); på nonox.app när `COMPANY_REGISTRY_LOCAL=true` har satts efter driftsättningen
Evidence: `tests/Feature/Company/LocalRegistryLookupTest.php`, `tests/Feature/PrivacyPolicyVersionTest.php`, `tests/Feature/Company/CreateCompanyTest.php`.
- `LocalRegistry` svarar ur `company_registry` före API-drivrutinen (Bolagsverket); personnummer frågas aldrig i registret, invändningar (hela posten eller namnet) gäller i samma fråga. Gränserna per användare och företag gäller före uppslaget; installationens gräns bara för API-anrop.
- Kom igång: bransch ur SNI 2025, arbetsgivare ur anställdaklassen och en K2-notis (ÅRL 1 kap. 3 §) som förslag, aldrig över det användaren valt. Arbetsgivare och K2 kräver SCB:s API-nyckel, som nonox.app inte har.
- Källraden "Enligt NONOX företagsregister (bearbetade uppgifter från Bolagsverket och SCB), hämtade …" med det äldre av källornas datum.
- Integritetspolicyn har en egen version (`PRIVACY_VERSION` 1.8.1, gäller från 2026-11-17); villkor och personuppgiftsbiträdesavtal är kvar på 1.8. Skatteverket-kopplingen står som "inte tillgänglig ännu" tills produktionsnycklarna finns.
Open legal-verify items: Bolagsverkets licensvillkor och praxis för förkortningarna HB/KB; ÅRL 1 kap. 3 § ordagrant; en ny version av integritetspolicyn till operatörsbytet 2027-01-11 (ERSATT, skickas inte: aviseringen av villkor 1.6 är ersatt av villkor 1.7–1.9; ny avisering om driftbolagsbytet skrivs separat) (med information till personerna i kön).
Next package: NONOX SaaS steg 2 (Stripe), sedan kö 14 och resten av kön i ordning.
