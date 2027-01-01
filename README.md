<div align="center">

<a href="https://nonox.app">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="public/brand/nonox-light.svg">
    <img src="public/brand/nonox.svg" alt="NONOX" width="300">
  </picture>
</a>

### Ditt företag. Din data. Ditt system.

Ett ekonomisystem med öppen källkod för svenska företag: bokföring, fakturor, moms, bokslut, lön, schema, personalliggare, lager och kök i ett system.<br>
Du äger din data, kan granska varje rad kod och alltid ta med dig allt ut.

[![CI](https://github.com/STAFE-GROUP-AB/nonox/actions/workflows/ci.yml/badge.svg)](https://github.com/STAFE-GROUP-AB/nonox/actions/workflows/ci.yml)
[![Senaste version](https://img.shields.io/github/v/release/STAFE-GROUP-AB/nonox?include_prereleases&label=version&color=FF5A36)](https://github.com/STAFE-GROUP-AB/nonox/releases)
[![Licens: AGPL-3.0](https://img.shields.io/badge/licens-AGPL--3.0-15171C)](LICENSE)
[![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4)](https://www.php.net)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20)](https://laravel.com)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16%2B-4169E1)](https://www.postgresql.org)

**[nonox.app](https://nonox.app)** · [Manual](https://nonox.app/manual) · [Säkerhet och regelverk](https://nonox.app/sakerhet) · [Flytta hit](https://nonox.app/flytta-hit) · [Branscher](https://nonox.app/branscher) · [Systemdokumentation](docs/systemdokumentation/README.md) · [Bidra](CONTRIBUTING.md)

</div>

---

> **Öppen beta.** Den driftade tjänsten på [nonox.app](https://nonox.app) är i öppen beta fram till den skarpa lanseringen av version 1.0 den **1 mars 2027**. Nya användare [ställer sig i kö](https://nonox.app/ko) och släpps in när de är godkända, eller kommer in via en inbjudan från ett företag. Programmet är öppen källkod och kan laddas ner och köras själv utan kö.

> **Prova utan att registrera.** På [nonox.app/prova](https://nonox.app/prova) får du ett eget påhittat demoföretag med ett års bokföring i två timmar, utan konto. Inget skickas utanför NONOX och allt tas bort när tiden är ute. Funktionen är avstängd från början överallt och slås på i /hq under Inställningar, efter att demodatabasen (en egen databas, `migrate --database=demo`) är skapad.

## Varför NONOX

- **Öppet.** All affärslogik är öppen källkod under AGPL-3.0. Vem som helst kan granska exakt hur siffrorna hanteras.
- **Korrekt.** Byggt efter Bokföringslagen, BFNAR 2013:2 och Skatteverkets regler. En bokförd verifikation kan aldrig ändras, varken i appen eller direkt i databasen.
- **Ditt.** Exportera allt när som helst: SIE4, underlag, fakturor och lönehistorik. Kör det själv eller låt oss sköta driften i Sverige.
- **Säkert och ärligt redovisat.** Vi granskar säkerheten och efterlevnaden av GDPR, AI-förordningen och andra regelverk och [publicerar resultatet](https://nonox.app/sakerhet), även det som återstår.

## Teknik

[Laravel 13](https://laravel.com), [Livewire 4](https://livewire.laravel.com), [Alpine.js](https://alpinejs.dev), [Tailwind CSS 4](https://tailwindcss.com) och [Laravel Jetstream](https://jetstream.laravel.com) för användare och företag, med **PostgreSQL** som databas. Testat med [Pest](https://pestphp.com), statisk analys med [Larastan](https://github.com/larastan/larastan) på nivå 8.

<details>
<summary><strong>In English</strong></summary>

NONOX is an open-source (AGPL-3.0) bookkeeping, invoicing, VAT, year-end and payroll system for Swedish companies, built with Laravel and PostgreSQL. Posted vouchers are immutable at the database level, every action is written to an append-only audit log, and everything can be exported as SIE4, CSV and PDF. The user interface is in Swedish; code, comments and commits are in English. See [CONTRIBUTING.md](CONTRIBUTING.md) to contribute, [docs/agents/QUICKSTART.md](docs/agents/QUICKSTART.md) for a fast start (also for AI coding agents), and [SECURITY.md](SECURITY.md) to report a vulnerability.

</details>

## Funktioner

Grupperat som i menyn i appen. Moduler slår varje företag på och av under Företagsinställningar → Moduler, utan att något raderas.

### Översikt
- Nyckeltal för företagaren (företagskontot, obetalda kundfakturor, att betala och momsen med sista dag), "Att göra" i den ordning det brådskar med en länk direkt till uppgiften, och de senaste verifikationerna. Var och en visas bara för roller som får se underlaget. Översikten sparas i cache och laddas om med en knapp.
- **Statistik och prognos:** intäkter och kostnader mot förra året, resultat per månad, likviditet med en tremånadersprognos som räknar med kund- och leverantörsfakturor, avtalsfakturor, lön och arbetsgivarskatter, moms och skattekontot och förklaras under diagrammet, största kunder och kostnader, och moms per månad. Varje diagram går att visa som tabell.
- **App på hemskärmen:** NONOX installeras som app på hemskärmen i mobilen, på surfplattan och datorn direkt från webbläsaren (PWA), utan App Store eller Google Play. Anställda som bara har Min sida får en egen app som öppnar Min sida, och lagerpersonalen kan lägga Skanna som en egen app som är låst till skanningen. Installerad zoomar appen inte av misstag vid dubbeltryck eller när man trycker i ett fält, men går att nypzooma; bilder på fakturor och artiklar öppnas i en helskärmsvisare. Utan internet visas en sida som säger det; ingen bokföring eller personuppgift sparas i enheten. Personalliggarens kiosk är en egen app som fungerar utan internet.
- **Krypterad chatt som raderas helt:** starta en chatt från vilken sida som helst och läs upp eller sms:a koden till supporten, revisorn eller kunden, som väljer Anslut till chatt. Allt krypteras i webbläsaren (AES-256-GCM, nyckeln lämnar aldrig webbläsaren), hålls bara tillfälligt och raderas helt när chatten avslutas, efter 30 minuter utan meddelanden eller senast efter 8 timmar. Varken innehållet eller chattens id sparas i databasen, behandlingshistoriken eller applikationens loggar. Med Följ mina sidor kommer den andra till samma sida (ADR-045). Chatten sparas i Redis om servern har det, annars som tillfälliga filer; `NONOX_CHAT_STORE` väljer.
- **Sök med ⌘K:** en sökning över allt du har behörighet att se: sidor och åtgärder, verifikationer, fakturor (nummer, OCR, belopp), kunder, leverantörer, konton, lön, personalliggare och inkorg. Den förstår filter som "faktura 1029", "> 10000 kr", "obetald" och "oktober".

### Mina företag och uppgifter
- För redovisningsbyråer och ägare med flera bolag: summor och en gemensam "Att göra" för alla klienter, med filter per konsult, deadline och typ, och sparade vyer. Sista dag för moms och AGI, ansvarig konsult och byråns egna anteckningar.
- **Månadsstängning:** en rad per klient med bankavstämning, leverantörs- och kundfakturor, moms, lön och AGI, periodiseringar och rapport, som fylls i från bokföringen där det går.
- **Uppgifter** (`/uppgifter`): delegera mellan byrån och kundens användare åt båda hållen, med kommentarer, checklistor, återkommande uppgifter (till exempel moms varje månad), notiser och ett valfritt dagligt mejl.
- **Koncernöversikt** (`/koncern`, ADR-060): för ägare av holding- och dotterbolag. Egna koncerner av de företag där du får se rapporter, med resultat och balans per företag bredvid varandra och en summakolumn, en ägarandel som bara visas, och förslag på koncerninterna elimineringar av markerade konton. Ett internt underlag och ingen koncernredovisning enligt ÅRL: ingenting bokförs, och ett företag försvinner ur vyn direkt när du tappar behörigheten till det.
- Koncernsammanställning: ett internt underlag med elimineringar och koncernrapporter som CSV och PDF, från en sparad körning. Det är ingen koncernredovisning enligt ÅRL, och ingenting bokförs.

### Försäljning
- Fakturor med OCR-nummer, PDF och utskick via e-post, bokförda automatiskt enligt fakturametoden eller kontantmetoden.
- Offerter och order som blir fakturor utan att något skrivs två gånger, och avtalsfakturering varje månad, kvartal, halvår eller år.
- Kostnadsställe och projekt på fakturarader, offerter och order, med förval från artikeln och kunden: intäkten bokförs på projektet, och med kontantmetoden delas betalningen på projekten i samma proportion som raderna. Projektregistret har kund, projektledare, status, datum, prisform, kontraktssumma och beräknad kostnad.
- Inbetalningar och delbetalningar, kreditfakturor och påminnelser. En faktura kan krediteras helt eller delvis, även när den är betald; det kunden ska ha tillbaka står i kundreskontran tills återbetalningen är registrerad. Bankens fil med inbetalningar (ISO 20022 camt.054) läses in och matchas på OCR-numret.
- Kundförluster: det obetalda på en faktura skrivs bort med minskad moms och fakturan stängs, så att kundreskontran stämmer mot 1510. Kund- och leverantörsreskontran kan tas fram för valfri dag och jämförs med 1510 och 2440.
- ROT- och RUT-avdrag, omvänd betalningsskyldighet för byggtjänster, och fakturor till andra EU-länder och export med rätt konto, momsruta och fakturatext.
- Kundfakturor i utländsk valuta (euro, dollar, pund, norska och danska kronor med flera): fakturan skrivs i kundens valuta och bokförs i kronor med Riksbankens kurs på leveransdagen (eller fakturadatumet), då momsen uppstår. Momsen och summan i kronor står på fakturan. Inbetalningen registreras i valutan, för hand eller från bankens fil, och kursvinst eller kursförlust bokförs. Kreditfakturan får samma kurs, och påminnelsen gäller beloppet i valutan.

### Inköp
- Leverantörsfakturor som PDF eller bild, kontering per kostnadsställe och attest av en annan person än den som registrerade. Egna attestflöden för leverantörsfakturor, betalfiler, inköpsorder, manuella verifikationer och kreditfakturor: steg i ordning med beloppsgränser, kostnadsställe, projekt eller leverantör som villkor, utvalda attestanter eller kostnadsställets ägare, flera som ska godkänna och ersättare som godkänner på uppdrag av någon; varje beslut sparas och kan inte ändras. En verifikation eller kreditfaktura som väntar på attest är ett utkast utan nummer, så serierna förblir obrutna, och sidan Att godkänna visar allt som väntar på ens attest. Fakturor i utländsk valuta räknas om med Riksbankens kurs, och kursvinst eller kursförlust bokförs när fakturan betalas.
- Betalfiler till banken (ISO 20022 pain.001) för Danske Bank, Handelsbanken, Länsförsäkringar, Nordea, SEB, Swedbank och sparbankerna. En betalfil godkänns av en annan person innan den kan laddas ner, och bokförs när banken har betalat.
- Automatisk avstämning av betalfiler mot bankens svar: statusrapporten (pain.002), debiteringsaviseringen (camt.054) eller kontoutdraget (camt.053) läses in, varje betalning hittas på referensen i betalfilen, avvisade betalningar visas med bankens orsak på svenska och fakturan kan betalas igen, och det banken har betalat bokförs i serie E. Samma svar bokförs aldrig två gånger. Med bankkopplingen föreslås betalningarna ut direkt från banken.
- En tolkad faktura kopplas till leverantören som redan finns i registret, även en utländsk utan organisationsnummer (momsnummer, IBAN, e-postdomän eller namn), och ett liknande namn föreslås i stället för att leverantören läggs till igen.
- Kreditnotor från leverantörer, inköp från andra EU-länder, tjänster från länder utanför EU och omvänd betalningsskyldighet, med momsen i rätt rutor.
- Import av varor från länder utanför EU: leverantörens faktura bokförs utan moms, och du skriver in beloppen från Tullverkets tullräkning (tullvärde, tull och bikostnader per momssats), så föreslår NONOX verifikationen för importmomsen till rutorna 50, 60–62 och 48 med tullräkningens datum.

### Register
- Kunder, artiklar och leverantörer med pris, moms och konto. Per kund syns vad den fakturerats i år och vad som är obetalt.
- **Enheter:** ett enhetsregister för hela företaget (styck, löpmeter, kvadratmeter, kubikmeter, förpackning och egna) är det enda stället enheter skapas. Varje artikel har en lagerenhet, en inköpsenhet och en försäljningsenhet, med längd, bredd och tjocklek för trä och skivor, och NONOX räknar om mellan dem med exakta bråk. Fakturor, offerter, order, avtalsfakturor, offertmallar, recept och inköpsorder väljer enhet ur registret, och utskrifter, API och Peppol visar enhetens kod.
- **Prislistor:** under Register → Prislistor gör du prislistor för en kundgrupp eller för en annan valuta, kampanjer med start och slut, och kanallistor för kassan eller kundportalen. En lista kan följa grundpriset eller en annan lista med en procent och en avrundning (hela kronor, hela och halva kronor, slutar på ,90, slutar på 9, hela tiotal), så den följer med när grundpriset ändras. Ett pris har en antalstrappa, en enhet och en period, så en prishöjning kan förberedas och det gamla priset finns kvar i historiken; två priser för samma artikel, enhet och antal får inte överlappa. Kunderna läggs i kundgrupper med en prislista, och en kund kan ha en egen lista som går före gruppens. På kundens flik Priser syns vad varje artikel kostar för kunden i dag, och på artikelns flik Priser syns grundprisets historik, var artikeln prissätts och priset på en valfri dag. Fakturor, offerter och order hämtar kundens pris ur listorna och prisavtalen när en artikel väljs, visar varifrån priset kommer och uppdaterar priserna bara när du ber om det; användningen i kassan och kundportalen kommer i ett senare steg. Under Prislistor → Prisuppdatering ändras många priser på en gång, med en procent, ett belopp, två indextal eller från en CSV- eller Excel-fil, med förhandsgranskning, datum framåt och möjlighet att återställa; en lista kan exporteras till samma filformat. Se [ADR-082](docs/adr/ADR-082-price-lists-and-customer-agreements.md).
- **Prisavtal:** under Register → Prisavtal gör du ett avtal om en kunds priser för en period: fasta priser per artikel med antalstrappa, och rabatter på ordinarie pris eller på en prislista, för en artikel eller alla artiklar. Avtalet skickas för signering med namnteckning via den inbyggda signeringen, eller aktiveras för hand med ett skäl som sparas. Ett aktivt avtal går före kundens prislista på fakturor, offerter och order, och dess priser ändras aldrig: en ändring görs som en ny version som tar över dagen efter att den gamla slutar. Bara ett utkast kan tas bort. Översikt påminner 30 dagar innan ett avtal löper ut, och med CRM påslaget kan avtalet kopplas till ett avtal i avtalsregistret och följa dess slutdatum. Se [ADR-082](docs/adr/ADR-082-price-lists-and-customer-agreements.md).
- **Hämta uppgifter med organisationsnumret:** namn, adress och företagsform hämtas ur NONOX företagsregister (bearbetade öppna uppgifter från Bolagsverket och SCB) när du lägger till ett företag, en kund eller en leverantör, och i företagsinställningarna. Finns numret inte där frågas Bolagsverkets API, om installationen har kopplats till det. När du skapar ett nytt företag föreslås också bransch utifrån branschkoden (SNI). Har registret storleksklasser från SCB:s API föreslås också om företaget är arbetsgivare, och en notis visas om att K2 kanske inte får användas. Numret kontrolleras först, svaret är ett förslag, och det du redan skrivit ändras bara om du väljer det. Avregistrerade företag och pågående konkurs eller likvidation visas. Leverantörens momsregistreringsnummer kan kontrolleras i VIES. Knappen syns när företagsregistret är inläst och påslaget, eller när API-uppgifter från Bolagsverket finns (gratis).

### Bokföring
- **Löpande:** verifikationer med obruten numrering, utkast, rättelser, konteringsmallar och underlag som kan fotograferas med mobilen. Kontosaldot syns direkt när du väljer konto och efter varje rad. Bankavstämning, periodiseringar, anläggningsregister med avskrivningar (tillgången kan skapas direkt när inköpet bokförs, och en investering på flera fakturor blir en tillgång), och inläsning av SIE4 i två steg med avstämning. Kunder, leverantörer, artiklar, obetalda fakturor och underlag från ett annat program läses in från en CSV-, Excel- eller ZIP-fil, med kolumnkoppling och en rapport före bekräftelsen.
- **Rapporter och moms:** saldobalans, resultat- och balansrapport, huvudbok, kontoanalys och verifikationslista per period och kostnadsställe, som PDF och CSV. Klicka på ett konto för att se dess huvudbok och vidare till verifikationen. Momsdeklaration med fil till Skatteverket, och EU-rapporter: periodisk sammanställning, underlag för OSS i kronor och euro (ECB:s kurs för kvartalets sista dag) och VIES-kontroll. Försäljning till privatpersoner i andra EU-länder får svensk moms under tröskelvärdet 99 680 kr och köparlandets moms via OSS över det eller när företaget valt det.
- **Bokslut:** räkenskapsår och årsskifte med varning när ingående balanser inte längre stämmer med förra årets utgående, bokslut med checklista och låsning, obetalda fakturor bokförda vid årets slut med kontantmetoden, omvärdering av obetalda kund- och leverantörsfakturor i utländsk valuta till balansdagens kurs, årsredovisning enligt K2 som PDF, och inkomstdeklaration 2 som SRU-filer. Ett aktiebolag kan också ladda ner årsredovisningen som iXBRL-fil (beta), men NONOX lämnar inte in den. För ett mindre aktiebolag vars räkenskapsår följer K3 tar NONOX fram en förhandsversion (beta) av årsredovisningen. Den är inte granskad av en auktoriserad redovisningskonsult, och en redovisningskonsult ska granska den innan den skrivs under. Bokslutet föreslår årets skatt för aktiebolag och ekonomiska föreningar (beta); en person granskar och bekräftar förslaget innan något bokförs, det är inte granskat av en redovisningskonsult och föreningarnas särregler hanteras inte. Inkomstdeklaration 4 för handelsbolag med INK4DU per delägare tas fram på samma sätt. NE-bilagan för enskild firma tas fram ur bokföringen, men SRU-filen och räkningen av räntefördelning, periodiseringsfond, expansionsfond och schablonavdrag öppnas först när en människa har kontrollerat årets satser; till dess fyller du i bilagan i Skatteverkets e-tjänst. Ägarna i ett aktiebolag får K10-underlag (beta) enligt reglerna från inkomstår 2026, med gränsbelopp, lönebaserat utrymme ur lönekörningarna eller lönekontona och årets utdelning, som PDF och SRU-fil; ingenting bokförs eller skickas.
- **Budget och prognos:** budget per resultatkonto och månad, med kostnadsställe och projekt om du vill. Börja tomt, som i fjol eller med en kopia, ändra med en procentsats, klistra in från kalkylark och läs in eller ladda ner som CSV. Budgeten (`#PBUDGET`) i en SIE-fil läses in med bokföringen eller för sig, och följer med SIE-exporten när du bockar i Ta med budget. Budget mot utfall jämför resultatet med budgeten för månaden och hittills i år, med avvikelse i kronor och procent. Budgeten bokförs aldrig. En låst budget kan inte ändras, bara kopieras eller tas bort, och är räkenskapsåret stängt sparas den. Rullande prognos: utfallet till och med en brytmånad och resten av året med budgeten, snittet av de senaste månaderna eller samma månad i fjol plus en procentsats, med egna belopp som markeras och behålls när prognosen räknas om. Rullande 12 månader visar de kommande tolv månaderna över årsskiftet ur prognosen och nästa års budget. Prognosen bokförs aldrig.
- **Projektresultat:** intäkter, kostnader per grupp, täckningsbidrag och marginal per projekt, för hela projektet eller ett räkenskapsår och månad för månad, mot budgetens rader på projektet och mot kontraktssumman och den beräknade kostnaden. Ett klick på ett konto visar raderna bakom beloppet. En enhetschef ser bara sina egna projekt, utan personalkostnader.
- **Analys:** egna frågor till bokföringsrader, budget, kund- och leverantörsfakturor och sammanräknad lön. Du grupperar i rader och kolumner, filtrerar, jämför med samma månader året innan och klickar dig ner till posterna bakom ett belopp. En enhetschef ser bara rader på sina egna enheter, utan personalkostnader, och lön visas aldrig per person: små eller dominerade grupper döljs.
- **Pågående projekt och faktureringsplan:** upparbetat men ej fakturerat och fakturerat i förskott på projekt till fast pris utan arbetsorder vid bokslutet, med färdigställandegrad ur kostnaderna mot den beräknade totala kostnaden och två verifikationsutkast som du själv bokför. En faktureringsplan per projekt med delfaktureringar som blir fakturautkast med projektet på raden.
- **Inställningar:** kontoplan enligt BAS 2026 (kontoplanen bygger på BAS kontoplan 2026 från BAS-kontogruppen, bas.se), verifikationsserier, kostnadsställen och projekt.
- En bokförd verifikation kan aldrig ändras, och databasen själv vägrar. En kedja av kontrollsummor avslöjar ändringar i efterhand och kontrolleras varje natt.

### Lön (modul)
- Anställda, Skatteverkets skattetabeller, månads- och timlön, frånvaro, sjuklön med karensavdrag per sjukperiod (rest förs vidare till nästa månad och vid återinsjuknande) och arbetsgivaravgifter med sänkningen för unga. Timlön räknas från godkända tidrapporter, även från personalliggaren. Godkända timmar från tidigare månader som ingen lönekörning betalat blir en fråga i nästa lönekörning: ta med dem nu eller inte än.
- Lönekörning med attest, lönebesked som PDF, lönefil till banken och bokföring i serie L.
- Löneunderlag från schemasystem som PAXml eller CSV: timmar, OB och tillägg blir förslag i lönekörningen, koderna kopplas till lönearter en gång per system, och en person godkänner raderna innan de kommer med i lönen.
- Semester enligt semesterlagen, förmåner, traktamente och milersättning med körjournal, tjänstepension, utlägg med kvitto, lönerevision och slutlön.
- Arbetsgivardeklaration (AGI) som XML enligt Skatteverkets schema, och ett lönearkiv som finns kvar när modulen stängs av.
- Inför ett nytt löneår: årets satser med källa läses in varje natt som okontrollerade, och Lön → Regler visar för nästa utbetalningsår vilka regler som är kontrollerade, väntar på kontroll eller inte är publicerade ännu, och om skattetabellerna är inlästa (från Skatteverkets fil eller öppna data). Lön för december som betalas i januari räknas med det nya årets värden.
- Min sida för anställda: lönebesked, sjukanmälan, vård av barn, semesteransökan, utlägg och körjournal.
- Körjournal (av från början): resor skrivs in för hand, utan GPS, och en månad skickas in som milersättning som godkänns och betalas med lönen, för egen bil och för förmånsbil (ruta 050). Under Förmånsbilar visas körningen i tjänsten och privat som underlag, och ägaren till en enskild firma bokför resor i egen bil som ett verifikationsutkast mot 2018.

### Avtal (modul)
- Kollektivavtal i lönen: avtalets värden som versionerad data med källa till parternas egna texter, aldrig som avtalstext. Data för Gröna Riks (medlem och hängavtal), Besöksnäringens tjänstemannaavtal, Detaljhandeln, Handelns tjänstemannaavtal, Lager och E-handel, bageriavtalet, Frisöravtalet och Träindustriavtalet (trä- och möbelindustrin, TMF–GS).
- En avtalsversion används först när en namngiven person har jämfört den med källorna; till dess stoppas lönekörningen för de anställda som omfattas. Frisöravtalets och Träindustriavtalets värden för 2025–2027 kan inte kontrolleras förrän avtalstexterna är publika.
- Företaget väljer avtal och om det är bundet som medlem eller genom hängavtal; varje anställning får avtal, lönegrupp och branschvana.
- Redan uppdelade timmar för OB och övertid, inmatade eller från en löneunderlagsfil, prissätts med avtalets sats för arbetsdagen, och lönebeskedet visar version och källa. Minimilönen kontrolleras per lönegrupp, ålder och branschvana och ger en varning på lönekörningen. Avtalskalender med aftnar och storhelger.
- Med NONOX AI påslaget läses hängavtal och anställningsavtal som text där personnummer, bankuppgifter och adresser är dolda, och AI:n föreslår avtal, lönegrupp och andra uppgifter med citat och sida. Inget förs in förrän en person godkänner det.
- Med Planering: OB avrundas enligt avtalet, övertid och mertid räknas per vecka eller per beräkningsperiod för rullande scheman, delas i Gröna Riks och Detaljhandeln upp per övertidsart enligt avtalet (i anslutning, därutöver, inte i anslutning, kväll, helg och fridag), i Detaljhandeln med bara det högsta av OB och övertid på samma tid, varje timme med satsen för dagen den arbetades, och övertiden kan tas ut som komptid med avtalets faktor per art. Komptidssaldot förs i lönen och syns på lönespecen och i Min sida. Sjuklönen räknas från det publicerade schemat med OB, och karensavdraget vid oregelbunden tid på den attesterade tiden före sjukperioden (annars schemat).
- Avtalets semester (procentsats, semestertillägg och lägsta semesterlön per dag), tjänstepension (SAF-LO, ITP 1) och avtalsförsäkringar räknas och bokförs med lönen, och underlaget till Fora och Collectum laddas ner per månad. Provision med garanti, jour, beredskap, restid och kostavdrag räknas med avtalets satser.
- Lokala avtal: företagets avvikelser från branschavtalet läggs in för hand eller läses av NONOX AI, och används i lönen först när en behörig person har kontrollerat dem.
- Gyllene lönespecar för varje avtal, uträknade för hand ur avtalsfilerna, körs i testerna.
- Avtalets sjuklön, även utan Planering: avtalets timvärde (12/52, 12,2/52, månadens arbetstimmar, 4,6 % per dag), karens i tid, och tjänstemännens sjukavdrag från dag 15 med taket 105 dagar på tolv månader, direkt övergång och fasta tillägg och rörlig lön i månadslönen.
- Inte byggt ännu: övertidsarter i andra avtal än Gröna Riks och Detaljhandeln, kost och bostad i avtalets månadslön vid sjukdom, ITP 2, och Foras och Collectums egna filformat.

### Personalliggare (modul)
- Lokaler och personal med in- och utcheckning i en kiosk på en surfplatta, som fungerar även utan internet, med kod, personlig QR-kod eller mobil incheckning.
- Liggaren skrivs bara till, med en kedja av kontrollsummor och rättelser som syns bredvid originalet. Kontrollbesöket ("Skatteverket är här") visar och exporterar liggaren.
- Kiosken sparar aldrig koderna. Personnummer för kontrollbesöket utan internet sparas bara krypterade och öppnas med en chefs kod.
- Den som saknar svenskt person- eller samordningsnummer registreras med sitt utländska ID-nummer och landet som utfärdat det, och inhyrd personal kan ha en utländsk arbetsgivare.
- Liggaren sparas två år efter utgången av det kalenderår då räkenskapsåret slutade, även vid brutet eller förlängt räkenskapsår, och gallras sedan automatiskt.

### Planering (modul) – ny
- Schema med lönekostnad: veckovy och dagvy där passen dras på plats, mallar och kopierade veckor, öppna pass, avdelningar och kompetenser. Lönekostnaden räknas medan du planerar, med OB enligt kollektivavtalet, och varningar för dygnsvila, veckovila, raster och minderåriga.
- Schemat publiceras med besked i appen och via e-post. Min sida visar mitt schema, lediga pass att ta, byten och kalenderlänk.
- Schema och personalliggare blir löneunderlag: planen jämförs med in- och utcheckningarna, chefen attesterar avvikelserna och tiden blir tidrapporter med timlön, OB per OB-art enligt avtalet och övertid eller komptid, direkt i lönekörningen. Utan personalliggare kan chefen skriva in arbetad tid, även en dag utan planerat pass.
- Bemanning och kostnad: planerad och faktisk tid och lönekostnad i procent av försäljningen ur bokföringen, dag för dag.
- Frånvaro i schemat: godkänd frånvaro visas som Frånvarande, aldrig orsaken, med en varning när ett pass läggs på en frånvarodag och en sak att göra när publicerade pass hamnar hos någon som är borta.
- Kostnadsställen på passen: avdelningen och passet kan ha ett kostnadsställe som följer med till tidrapporterna och lönens verifikation, med arbetsgivaravgifterna fördelade efter avgiftsunderlaget på varje kostnadsställe.
- Uppgifter på passen: återkommande uppgifter efter avdelning, kompetens, veckodag och klockslag läggs på passen när de sparas och publiceras. Personalen bockar av dem på Min sida och planeraren ser det på schemat, utan namn och utan jämförelse mellan personer. Ett stöd i arbetet, inte egenkontroll.
- Meddelanden till personalen: skriv till personen på ett pass, alla som jobbar en dag, en vecka eller på en avdelning, eller alla anställda, och be om bekräftelse. Personalen läser på Min sida och får en notis och ett mejl utan texten; planeraren ser per meddelande vem som har läst. Texten sparas krypterad och tas bort efter tolv månader.
- Bemanningsbehov: en uppskattad prognos för försäljningen (snittet för samma veckodag de senaste veckorna, helgdagar från samma helgdag förra året, egna ändringar med anledning) och bemanningsmål per avdelning, med försäljning per bemannad timme och minsta bemanning. Fördelningen per timme kommer från kassans kvitton eller en egen timprofil. Schemats dagvy visar behovet mot passen timme för timme, med varning för under- och överbemanning.
- Budget för personalkostnad: per vecka för hela företaget eller en avdelning, som ett belopp eller en andel av prognosen. Schemat visar den beräknade kostnaden mot budgeten och varnar från 95 % och vid 100 %, utan att stoppa planeringen. Schema över företag visar varje företags budget.
- Schemaförslag: NONOX föreslår vem som ska ta de öppna passen, utan att bryta mot vilotiderna och arbetstidsreglerna i företagets inställningar, frånvaro, kompetens eller vad personalen sagt att de inte kan, och med timmar, kvällar och helger jämnt fördelade. Lönen påverkar aldrig valet. Med bemanningsbehovet påslaget föreslås också de nya pass som behövs enligt prognosen, i företagets passlängder och inom veckans budget. Varje förslag visar varför, och det du godkänner blir utkast i schemat.
- Schema över företag: veckan för alla företag där du får se schemat på en sida, med pass, planerad tid och uppskattad kostnad per företag, och varning när samma person har krockande pass i två av företagen. Sidan går bara att läsa; ändringar görs i varje företag.

### Lager (modul) – ny
- Lagerförda artiklar i samma artikelregister som fakturorna, med fliken Avancerad: EAN/GTIN med kontroll av kontrollsiffran, SKU, skannerkod, inköpspris, leverantör, egenskaper, mått och vinstmarginalbeskattning för begagnat.
- Lagerställen i lager, zoner, hyllor och fack med en kod per plats (HL-A-03-2), och saldo per artikel och plats.
- Inleveranser från leverantörer, hela eller i delar, med eller utan koppling till leverantörsfakturan. Plocklistor från order, faktura eller för hand, sorterade efter plats, i mobilen eller som PDF.
- Inköpsorder till leverantörer i leverantörens enhet, som PDF via e-post eller utskrift, med en ny version när en skickad order ändras. Varorna tas emot mot ordern och leverantörsfakturan stäms av mot det som kom, utan att något bokförs två gånger. Inköpsförslaget räknar fram vad som behöver beställas utifrån beställningspunkter, öppna kundordrar och det som redan är på väg, och gör ett utkast per leverantör. Med en attestgräns skickas ordrar över beloppet bara av den som får attestera dem.
- Inventering per hylla eller hela lagret, där skillnaderna förs in med en orsak. Varje lagerrörelse sparas och kan aldrig ändras.
- Lagervärde vid bokslut enligt FIFO eller vägt genomsnittspris med lägsta värdets princip, och lagerförändringen bokförd med ett klick per lagerslag: råvaror mot 1410/4910 och handelsvaror mot 1460/4960. Ett K2-företag kan välja 97-procentsregeln. Rollen Lagerpersonal ser saldon men inga priser.
- Bilder på artiklarna, tagna direkt med mobilens kamera, med huvudbild i listorna, på plocklistan och i API:t. Med NONOX AI föreslås benämning, beskrivning, varumärke, egenskaper och EAN-kod från bilderna, och du bockar i vad som ska användas. Snabbregistrera en ny vara med kameran.
- Etiketter med pris, EAN-streckkod eller QR-kod för artiklar och platskod för hyllor och fack, på A4-etikettark eller i etikettskrivare. Etikettstudion visar etiketten i skala medan du ändrar mallen och varnar för det som inte får plats. Utskrift från artikellistan, en inleverans eller ett helt hyllträd, och filtret Ej utskrivna.
- Batch och serienummer: följ en artikel per batch med bäst före-datum eller per serienummer, plocka det som går ut först och spåra en batch från leverantören till de kunder som har fått den.
- Flyttorder mellan lager: varorna är på väg tills de tas emot, kan tas emot i delar och räknas med i lagervärdet hela tiden.
- Behovsplanering: NONOX räknar vecka för vecka ut vad som behöver köpas in eller tillverkas, utifrån prognos, kundordrar, stycklistor, lager och det som redan är beställt, och gör förslagen till utkast. Den beställer, släpper och bokför ingenting.
- Skanna med mobilen: ta emot, plocka, flytta, inventera och slå upp varor med telefonens kamera, en Bluetooth-skanner eller en handskanner. Fel vara vid plock ger rött blink, ljud och vibration. Fungerar utan nät: allt sparas i telefonen och skickas en gång när det finns nät.
- Kassakopplingar (modul, ADR-042) för Zettle och Onslip 360: varje köp sparas en gång och dras från lagret, rader utan artikel väntar på att kopplas, lagerändringar skickas till Zettle som ändringar, artiklarna läggs upp i kassan och varje dag blir ett verifikationsutkast i serie K. Kräver att den som driftar registrerar en egen app hos kassaleverantören (se `.env.example`); öppnas på webbplatsen när det är gjort.

### Arbetsorder (modul) – ny
- Arbetsorder för hantverkare: tid och material på plats i mobilen, med typer av arbete (Arbete, Resa per resa eller kilometer, maskiner), material från lagret, från en attesterad leverantörsfaktura (vidarefaktureras en gång) eller skrivet för hand, och foton. Ett projekt skapas per arbetsorder. Rollen Utförare ser bara sina egna jobb och aldrig några priser.
- Tid och material kan aldrig ändras eller tas bort, bara backas med en motpost och ett skäl. Det som finns på en utfärdad faktura krediteras i stället.
- Fakturaunderlag blir ett fakturautkast: ROT- och RUT-avdrag bara på arbete (aldrig resor eller material), med arbetade timmar och typ av arbete på fakturan, flera köpare som delar avdraget, och omvänd betalningsskyldighet för byggtjänster som följer kunden. Löpande räkning, fast pris eller ungefärligt pris med varning vid 15 procent, a conto-planer och ett specificerat underlag som PDF.
- ÄTA som kunden signerar med namnteckning innan arbetet görs, via länk eller på plats i hantverkarens telefon efter en kod till kundens egen e-post. Muntligt godkännande och arbete utfört utan kundens besked (8 § konsumenttjänstlagen) registreras med skäl och kontaktförsök. Ett beslutat ÄTA kan aldrig ändras.
- Påminnelse om sista dag att fakturera byggtjänster, och bokslutssteget Pågående arbeten som föreslår verifikationer för upparbetat och förskott men aldrig bokför själv.
### NONOX SaaS – återkommande intäkter (modul) – ny
- Återkommande intäkter ur avtalsfakturering och avtalsregistret: MRR och ARR, rörelser per månad (ny, återaktiverad, återupptagen, utökning, minskning, paus, churn, valutaeffekt och rättelse) som summerar till öret, kundchurn, brutto och netto intäktschurn, NRR och GRR över tolv månader, kohorter och ARPA. Varje belopp går att öppna ner till kunden och avtalet, och varje lista laddas ner som CSV.
- Varje ändring av ett avtal sparas som en version med ett datum den gäller från, och kan inte ändras i efterhand. En uppsägning räknas som churn först när den sista betalda perioden är slut.
- En stängd månad ändras aldrig: det som blir känt senare bokas som rättelse i nästa öppna månad, och översikten visar stängda månader som rapporterat eller med rättelser. Varje natt kontrolleras att varje stängd månad går att räkna fram igen till öret. Nyckeltal för styrning, inte bokföring.
- Stripe i NONOX Connect: företaget kopplar sitt eget Stripe-konto med en begränsad nyckel som bara kan läsa (en hemlig nyckel vägras), och prenumerationerna räknas i MRR och rörelserna. Nyckeln sparas krypterad och visas aldrig igen. Stripe-kunder kopplas till kundregistret med kundnummer eller momsnummer, eller som förslag som en person godkänner; en kund som inte är kopplad räknas för sig tills den kopplas, och en senare koppling visas som rättelse. Valfri webhook med kontrollerad signatur, annars läses ändringarna varje timme.
### Kök (modul) – ny
- Recept med portionskostnad och marginal per rätt: ingredienser med nettomängd, svinn och utbyte, grundrecept som sås och fond i flera nivåer, och versioner från ett datum så att tidigare försäljning räknas med det recept som gällde då. Kostnaden räknas från lagrets värde enligt företagets värderingsmetod.
- Menyn med portionskostnad, pris, täckningsbidrag och råvarukostnad i procent, och från kassan sålda portioner, snittpris och intjänat bidrag. Rätter över företagets mål markeras; NONOX ändrar aldrig ett pris.
- Svinn med orsak, på sidan eller med mobilens Svinn-ruta: en råvara eller en hel rätt som dras från lagret enligt receptet. Tallrikssvinn vägs i kg. Loggen kan inte ändras, bara rättas med en ny rad.
- Personalmat som dras från lagret som eget bruk, och med Lön påslaget föreslås kostförmånerna till lönen, där löneadministratören godkänner dem. Ingen verifikation och ingen moms bokas för svinn eller personalmat.
- Avvikelser mellan två inventeringar: vad kassans försäljning borde ha använt, svinn och personalmat, jämfört med vad som räknades. Kan också dra råvarorna från lagret varje natt när kassan säljer (avstängt från början). Rollen Kökspersonal registrerar utan att se några priser.

### Tillverkning (modul) – ny
- Stycklistor med komponenter i flera nivåer och arbetssteg: komponenter med nettomängd i valfri enhet som artikeln kan räknas om till, spill i procent, och arbetssteg som Kapning, Montering och Lackering med minuter. Varje ändring blir en ny version från ett datum, och en stycklista som skulle gå i en ring stoppas.
- Arbetssteg med timkostnad och kapacitet i timmar per dag. Timkostnaden är företagets egen siffra och gäller nästa kalkyl.
- Kalkyl på offerten och ordern: hämta stycklistan till en rad, ändra den för just den raden utan att mallen ändras, och se material, arbete, omkostnadspålägg, kostnad per styck, täckningsbidrag och marginal per rad och för hela dokumentet. Kalkylen syns bara internt, aldrig på kundens PDF, och följer med när offerten blir en order. Radens stycklista kan sparas som en ny stycklista.
- Verkstadsterminal: surfplattor i verkstaden där var och en trycker på sin bild, skriver en kod på fyra siffror och rapporterar timmar och minuter för i dag på en öppen tillverkningsorder och ett arbetssteg. Tiden blir arbetskostnad på ordern, men är produktionstid och inte närvaro eller lönetid. Rapporterna kan bara rättas med en ny rapport, var och en ser bara sina egna, och namnet tas bort ur rapporten efter 24 månader. Ett arbetssteg kan markeras som väntande på material eller på arbete. Plattan kopplas med en engångskod, och de som är på den behöver inget konto.
- Efterkalkyl: kalkyl mot rapporterad tid per produkt och arbetssteg med spridning och utveckling, köer mot kapacitet och väntande order, material och arbete var för sig. Per produkt och arbetssteg, utan vy per person; spridning och utveckling döljs när färre än tre personer har rapporterat (ADR-071 §7). En väntande markerings orsak kan tas bort, och tas bort av sig själv efter ett år.
- Tillverkningsorder: en order för en produkt och ett antal, mot lager eller till en rad på en kundorder, med en egen kopia av stycklistan. Utkast → frisläppt → startad → färdig, eller makulerad. En frisläppt order reserverar komponenterna i inköpsförslaget, och sidan visar per komponent vad som finns i lager, vad andra order har reserverat, vad som kommer och vad som saknas. Startad tar komponenterna ur lagret till sitt lagervärde (FIFO eller vägt genomsnitt); färdigmeld tar ut resten och tar emot produkterna i lagret till tillverkningskostnaden, material plus arbete till arbetsstegens timkostnad (omkostnader bara om företaget väljer det). Ingen verifikation per order: vid bokslutet räknas pågående order som produkter i arbete på ett eget konto (1440/4940 från början). Makulerad lägger tillbaka det som togs ut.
- Planeringskalender för verkstaden: tidslinje, ordrar med utlovat datum mot prognos och trafikljus, resurser per person och arbetsstation, leveranskalender och avvikelser. Planen läggs i tur och ordning efter prioritet och utlovat datum på personer med rätt kompetens och lediga arbetsstationer, med material, frånvaro, stopp och övertid, och räknas om av sig själv när något ändras. Avvikelser visar vilka leveranser som flyttas, med beräknade förslag (flytta, dela, övertid, prioritet), Tänk om prövar ändringar utan att röra planen, och ett nytt leveransdatum går till kunden först efter granskning. Frånvaro visas bara som "Frånvarande".
- Storskärm i verkstaden: en tv på väggen som visar dagens planerade arbete per tillverkningsorder med arbetssteg, arbetsstation och klockslag, vad planen säger blir försenat och med hur många arbetsdagar, vad som är lovat de närmaste fem arbetsdagarna, och arbetssteg som väntar eller arbetsstationer som står still. Skärmen kopplas en gång med en engångskod och hämtar läget var 30:e sekund; ingen är inloggad vid den. Den visar inga namn på personer, ingen frånvaro, inga kundnamn och inte orsaken som skrivits in när något väntar.

### CRM (modul) – ny
- Kunder och prospekt med kontaktpersoner: när modulen är på blir Kunder ett CRM, och varje kund i kundregistret får ett kort. Ett prospekt får kundnummer först när det blir kund. En person kan höra till flera företag med en roll hos varje (beslutsfattare, ambassadör, påverkare, användare, fakturamottagare), och varje person har en rättslig grund enligt GDPR.
- Aktiviteter med nästa steg: samtal med utfall, möten, anteckningar, e-post och uppgifter, och Mina aktiviteter med försenat, i dag och kommande. Klarmarkera med ett tryck, och NONOX frågar efter nästa steg.
- Nyckeltal ur bokföringen per kund: fakturerat de senaste tolv månaderna och totalt, obetalt och förfallet, betaltid i snitt och täckningsbidrag med andelen av försäljningen som har ett inköpspris. Tidslinje med aktiviteter, offerter, order, fakturor, betalningar och påminnelser.
- Kundstatus som följer fakturorna (prospekt, aktiv, inaktiv, förlorad med orsak), gallring av gamla kontakter, rollen Säljare som ser fakturerat, obetalt och betaltid per kund men inga verifikationer eller rapporter, byggt för mobilen och med i API:t.
- Affärer i en säljtratt: egna steg (högst sju) med sannolikhet, flera säljtrattar per affärsområde, värde, väntat avslut och ansvarig säljare. Dra korten mellan stegen, eller flytta dem med ett tryck i mobilen. En ny affär får alltid ett planerat nästa steg, och affärer som saknar ett hamnar under Att göra.
- Vunnen affär kopplas till offerten, ordern eller fakturan i bokföringen. Förlorad affär får en orsak och ett datum då säljaren påminns om att vinna tillbaka kunden.
- Kundkort och en egen sida för varje kontaktperson: snabbval för att ringa, mejla, logga och planera, fakta i en rad, kundens status eller affärens steg som en stegrad, historiken i flikar med antal och nyckeltalen ur bokföringen. En person som inte vill bli kontaktad kan inte ringas eller mejlas därifrån. I mobilen ligger de vanligaste snabbvalen fast längst ned.
- Prognos per månad (värde gånger sannolikhet, bredvid det som har vunnits), mål per säljare för möten, offerter och ordervärde som mäts ur CRM och faktureringen, och en översikt med säljtrattens värde, andel vunna, säljcykel och aktiviteter per vecka.
- Prospektera i företagsregistret: ett register över Sveriges juridiska personer ur SCB:s och Bolagsverkets öppna data (gratis, uppdateras varje vecka), med sökning på namn eller organisationsnummer i hela registret och filter på bransch (SNI 2025), ort, postnummer, bolagsform och registreringsdatum, 25–200 träffar per sida, och med SCB:s API-nyckel även storleksklass för anställda och omsättning, län och kommun. Enskilda firmor och namn på styrelseledamöter eller andra personer tas aldrig in. Företag med reklamspärr döljs i sökningen, och med SCB:s API-nyckel tas företag med spärr mot telefonförsäljning inte med i ringlistorna. Lägg till ett, flera eller alla träffar som prospekt utan dubbletter (ADR-047).
- Liknande företag utan AI: samma bransch, storleksklass och region som de kunder som har fakturerats mest, med en förklaring vid varje träff.
- Ringlistor som rings ett företag i taget: utfallet loggas med ett tryck, nästa steg planeras direkt, och Inget svar läggs sist i listan. Bevakning av kunder och prospekt i registret: ny adress, nytt namn, konkurs, likvidation och avregistrering blir en uppgift för den ansvarige. Betalningsanmärkningar, kreditbetyg och ny VD kräver en kreditupplysningstjänst och kommer när ett avtal finns.
- Kalenderlänk för CRM: dina planerade samtal, möten och uppgifter i Google Kalender, Outlook eller Apples Kalender genom en hemlig länk, som standard bara med typ och företag. Ett enstaka möte läggs in med en kalenderfil, och ett möte kan skickas som inbjudan till kontaktpersonen, aldrig till någon som är markerad Kontakta inte.
- Offerter och avtal signeras med namnteckning: kunden får en personlig länk, läser dokumentet och skriver under med musen, fingret eller en penna (eller skriver sitt namn), utan konto. Signaturen binds till PDF:ens kontrollsumma, kunden och företaget får ett signeringsbevis, och en signerad offert blir en order (och om du vill ett fakturautkast) medan affären vinns. En enkel elektronisk underskrift, inte BankID.
- Offertmallar med artiklar ur artikelregistret, inledning, villkor och giltighet; offerten får dagens priser när den skapas.
- Avtalsregister med påminnelse: kundernas avtal med period, uppsägningstid, automatisk förlängning, värde och koppling till avtalsfaktureringen. Den ansvarige får en uppgift innan sista dag att säga upp.
- Mejl loggas på rätt kund: skicka en hemlig kopia eller vidarebefordra till företagets CRM-adress (inkorgens adress med +crm), så hamnar mejlet på kunden och personen med samma e-postadress. Hela texten sparas krypterad; ett kort utdrag visas på tidslinjen. Det som inte matchar väntar under Ej kopplade. Mejlmallar med fält för namn och företag skickas direkt från kundkortet och loggas.
- Utskick till segment: sparade filter efter status, taggar, ort, roll och rättslig grund som räknas fram när utskicket skickas (sidan Segment förklarar det med exempel), text i Markdown med företagets färg, postadress och avregistrering med ett klick i varje mejl. NONOX visar hur många som får utskicket och varför de andra inte får det (Kontakta inte, avregistrerad, privatperson utan samtycke till e-postreklam). Klick räknas per länk; NONOX vet inte vem som klickade, och öppningar mäts inte. Utskicken pausas automatiskt vid för många klagomål eller studsar.
- Webbformulär som skapar leads: ett formulär på er webbplats, utan kakor och utan skript från andra, som skapar ett prospekt, en kontaktperson och en uppgift att följa upp, med en frivillig ruta för nyhetsbrev som ger ett daterat samtycke.

### Signering (modul)
- Signering av egna PDF-dokument: flera undertecknare i vald ordning, kontroll av undertecknaren, kopiemottagare, påminnelser och en lista över alla signeringar. En enkel elektronisk underskrift, inte BankID.
- Fält placeras i PDF:en per undertecknare (underskrift, datum och textfält) i en redigerare som också fungerar med tangentbord och på mobil.
- Mallar med roller och massutskick till många mottagare ur en fil, med förhandsgranskning och resultat per rad. Mejl med färdigt dokument och signeringsbevis går till alla när alla har signerat, och ett eget dokument kan bevaras som räkenskapsinformation, spärras mot gallring och raderas för en enskild undertecknare när lagen tillåter.
- Vid egen drift, inte i den driftade tjänsten på nonox.app: försegling med en elektronisk stämpel (PAdES, inte en kvalificerad stämpel) och tidsstämpel, långtidsvalidering, en offentlig kontrollsida och underskrift hos en extern tjänst via Cloud Signature Consortiums API. De är avstängda på nonox.app tills en jurist har svarat på frågan om betrodd tjänst enligt eIDAS. BankID är inte byggt.

### Inkorg (modul)
- En egen e-postadress per företag för leverantörsfakturor, kvitton och dagsrapporter från kassasystem. Avsändaren kontrolleras (SPF, DKIM, DMARC), farliga bilagor spärras och alla bilagor virussöks innan något läses. Skräppost från okända avsändare sparas aldrig.
- Bara post från godkända avsändare tolkas; annat väntar i karantän tills någon godkänner avsändaren.
- Peppol-fakturor, SIE-filer och dagsrapporter läses utan AI, med mallar som en person godkänt.
- Gallring: avvisad post tas bort efter 7 dagar, och karantän som ingen hanterat efter 90 dagar.
- Fota kvitto: ett kvitto som företaget betalat fotas med mobilen direkt i inkorgen och kontrolleras och tolkas som en bilaga; inget bokförs förrän någon har godkänt det.

### NONOX API – öppet API (modul)
- Ett API för andra program: kontoplan, momskoder, räkenskapsår och låsta perioder, verifikationer (utkast, bokföring, rättelse och underlag), kunder, artiklar, kostnadsställen och projekt, kundfakturor (utkast, skapa, mejla, kreditera, betalningar och PDF), leverantörsfakturor (registrering, attest av någon annan och betalning), in- och utbetalningar, rapporter, momsdeklaration per period och SIE-export. Beskrivet i OpenAPI med exempel och dokumenterat för utvecklare på [nonox.app/utvecklare](https://nonox.app/utvecklare) (guider, referens och kodexempel i curl, PHP, JavaScript och Python, på svenska och engelska) och i [docs/api](docs/api/README.md). Gratis, utan tilläggsavgift.
- Appar ansluts med OAuth 2.0 (med PKCE) och godkänns av en ägare eller administratör med passkey, ett företag i taget. API-nycklar för egna skript har alltid ett slutdatum och visas bara en gång.
- En anslutning får aldrig mer än personen som gav den får göra just då. Varje skrivning kräver en Idempotency-Key och loggas.
- Öppet API med webhooks som signeras: bokförd verifikation, mejlad faktura, betald faktura och attesterad leverantörsfaktura skickas till en https-adress efter att bokföringen sparats, med skydd mot anrop till interna nät och nya försök i ett dygn.
- Testföretag med påhittade uppgifter för den som vill prova API:t, tydligt märkta och utan utskick.
- SFTP för SIE-filer: ett kassasystem eller en byrå lämnar SIE-filer i företagets egen SFTP-mapp, med inloggning bara med SSH-nyckel som läggs till med passkey. Varje fil granskas som en vanlig SIE-inläsning och väntar på att en person bekräftar; ingenting bokförs automatiskt. En SIE4-fil för året kan läggas ut för hämtning. Kräver att den som driftar sätter upp SFTP-servern SFTPGo, se [deploy/sftpgo](deploy/sftpgo/README.md).

### Bank (modul) – byggd, inte i drift på nonox.app
Modulen är byggd (ADR-034) men erbjuds inte i den driftade tjänsten på nonox.app än, eftersom det krävs ett avtal med en leverantör av öppen bankdata. Den som kör NONOX själv kan slå på den med ett eget avtal. Det här gör den:
- Företagets bankkonton kopplas med BankID genom öppen bankdata (PSD2), och transaktioner och saldon hämtas automatiskt en till fyra gånger per dygn i stället för att filer laddas upp. NONOX kan bara läsa, aldrig betala; betalfiler signeras fortfarande i banken.
- Varje bankkonto kopplas till ett konto i bokföringen (till exempel 1930). Transaktionerna föreslås mot bokförda rader och inbetalningar mot obetalda fakturor, och bankens saldo fylls i bankavstämningen. En person bekräftar alltid; modulen bokför aldrig själv.
- Påminnelse med e-post och under Att göra innan medgivandet går ut (högst 180 dagar), och bortkoppling när som helst. Kräver att den som driftar NONOX har avtal med Enable Banking; i den driftade tjänsten slås modulen på när de juridiska frågorna är besvarade.

### NONOX AI (modul)
- Läser leverantörsfakturor, kvitton och utlägg direkt när de laddats upp eller fotograferats, och föreslår konton och belopp med företagets egen nyckel till OpenAI, Claude eller Gemini. Med Lager påslaget föreslår den artikelns uppgifter från bilder på varan. En person kontrollerar och sparar alltid, AI:n sparar aldrig själv. Kvitton från anställda läses bara; AI:n bedömer aldrig inköpet eller personen.

### Aktiebok och styrelserum (modul)

- Aktiebok och styrelserum för aktiebolag: aktieboken som en historik där varje ändring är en egen händelse som inte kan ändras i efterhand, stämmor och styrelsemöten med dagordning, kallelse och protokoll som godkänns i NONOX, och påminnelser om det som ska anmälas till Bolagsverket. Datum för kallelser visas som råd tills en jurist har gått igenom reglerna.

### Företaget och din data
- Ingen registrerar sig själv: nya användare kommer in via kön (anmälan på /ko som ägaren godkänner i /hq med passkey) eller via en inbjudan från ett företag. Inloggningen skickar bara kod till befintliga användare och inbjudna, utan att avslöja vilka adresser som har ett konto. HQ kan stänga kön och öppna självregistreringen utan ny driftsättning.
- HQ kan peka ut ett driftbolag bland företagen i installationen: de andra företagen blir då kunder i dess kundregister och köanmälningarna prospekt i dess CRM, hålls uppdaterade utan dubbletter och gallras med kön. Utan driftbolag händer ingenting, vilket är standard när du kör NONOX själv.
- Flera företag per användare med roller: ägare, administratör, redovisningskonsult, bokförare, attestant och revisor. Ägarskap kan föras över, och ett företag kan arkiveras så att det bara kan läsas.
- Passkey som andra steg vid inloggning för den som kan se sjukfrånvaro, lönebesked eller fullständiga personnummer. Ägaren kan kräva passkey för alla i företaget.
- Export av allt när som helst. Arkivpaket per räkenskapsår med SIE-fil, rapporter, underlag, fakturor och behandlingshistorik, med kontrollsumma för varje fil, som går att läsa utan NONOX.
- Dokument: företagets avtal, försäkringar, tillstånd och policyer på ett ställe, med versioner, taggar, kopplingar till kunder, leverantörer och projekt och sökning i rubrik, taggar och PDF-text. Varje dokument sparas som räkenskapsinformation, avtal, personal eller övrigt; räkenskapsinformation kan inte raderas förrän sju år efter utgången av det kalenderår då räkenskapsåret avslutades, en bevarandespärr hindrar all radering och personaldokument syns bara för den som får se känsliga löneuppgifter. Filerna lagras krypterade med kontrollsumma och kommer med i arkivpaketet.
- Behandlingshistorik över allt som görs, och dataskydd: registerutdrag, radering av eget konto, gallring och personuppgiftsbiträdesavtal.
- Eget varumärke: logga och färger på fakturor, lönebesked och Min sida.
- Redovisningsbyråns varumärke: en byrå kan visa sin logga och sina färger för sina kunder i appen, på Min sida och i mejlen om inloggning och uppgifter. Kunden väljer själv sin byrå, kopplingen ger byrån ingen behörighet, och kundens egna fakturor och lönebesked behåller kundens varumärke.
- Flytta hit: flyttguide steg för steg och direkt flytt från Fortnox via deras API. Från andra program läser du in kunder, leverantörer, artiklar, obetalda fakturor och underlag med en fil under Bokföring → Läs in register, i två steg där du ser en rapport innan något sparas.
- Företagsguiden: hur du startar och driver företaget, med moms, skatt och ansvar förklarat på vanlig svenska och källor från Skatteverket, Bolagsverket och lagtexten (i beta tills en redovisningskonsult har granskat texterna). I appen visar Min startplan vad just ditt företag behöver göra, efter företagsform, bransch och momsregistrering, och tips från guiden syns på sidorna där de hör hemma.
- Momsbufferten: hur mycket av pengarna på banken som är moms, personalskatt och arbetsgivaravgifter, räknat ur bokförda verifikationer: saldot på bankkontona, momsen som ännu inte är redovisad och den på 2650, skattekontot och, om du anger beloppet från beslutet, kommande preliminärskatt. Momsen per deklaration och vad som blir kvar, på översikten och i Mina datum.
- Mina datum: företagets sista dagar för moms, periodisk sammanställning, arbetsgivardeklaration, preliminärskatt, inkomstdeklaration, årsstämma och årsredovisning de kommande 15 månaderna, räknade ur företagets inställningar och räkenskapsår. Datum som inte är bekräftade är märkta, och rekommendationer skiljs från datum i lagen. En personlig kalenderlänk för Google, Apple och Outlook, påminnelser under klockan och under Att göra, och de närmaste datumen på översikten.

### På väg
- Tvåvägssynk med Google Kalender och Outlook för CRM: byggd, och slås på när tjänsten är registrerad hos Google och Microsoft och företaget tillåter det.
- Utländsk valuta: betalfiler i utländsk valuta.
- NE-bilagan för enskild firma som SRU-fil, när årets satser har kontrollerats av en människa.
- Digital inlämning av årsredovisningen till Bolagsverket (iXBRL). Aktiebolag kan redan ladda ner årsredovisningen som iXBRL-fil (beta); NONOX lämnar inte in den än, och fastställelseintyget skrivs under hos Bolagsverket.
- Momsdeklaration, arbetsgivardeklaration, skattekonto och Skatteverkets meddelanden utan filer, från den 1 februari 2027. Momsdeklarationen till Skatteverket utan fil, efter inloggning hos Skatteverket med e-legitimation; du skriver under hos Skatteverket (byggd mot Skatteverkets testtjänst och provas där av ett fåtal pilotanvändare; kommer den 1 februari 2027; ansökan om driftsatt tjänst är inskickad). Till dess laddar du ner filen och lämnar den hos Skatteverket. Arbetsgivardeklarationen, skattekontot och Skatteverkets kundhändelser är också byggda mot testtjänsten och provas av samma pilotanvändare; inget av det är påslaget för vanliga användare på nonox.app.
- Bankkoppling med BankID genom öppen bankdata (PSD2) på nonox.app: modulen Bank är byggd (se ovan) och slås på i den driftade tjänsten när det finns ett avtal med en leverantör av öppen bankdata. Till dess läser du in bankens filer.
- E-faktura via Peppol genom Qvalia, från den 1 februari 2027: skicka kundfakturor och ta emot leverantörsfakturor i inkorgen enligt Peppol BIS Billing 3.0. Byggt, och slås på när den första kunden vill skicka e-faktura (ADR-050).
- Kundportal där dina kunder loggar in med en kod i mejlet och ser sina fakturor, kreditfakturor, påminnelser och kontoutdrag, betalningsuppgifterna med OCR-nummer och sina offerter, som de kan godkänna, och ställer frågor till dig (ADR-075). Byggd, och slås på när en jurist har granskat hur kundernas kontaktpersoners uppgifter får behandlas.
- Färdiga kopplingar från kassasystem och e-handel, direkt eller via de integrationsplattformar som programmen redan använder. API:t och webhooks finns; kopplingarna byggs mot dem.

Det som pågår, är planerat eller önskat står på färdplanen på webbplatsen (`/fardplan`), och allt som har levererats, och de utredningar och granskningar som ligger bakom, står med datum och klockslag i ändringsloggen (`/andringslogg`, med RSS-flöde), grupperat efter projektets faser. Båda skrivs på vanlig svenska för den som inte läser koden; posterna finns i `docs/andringslogg` och `docs/fardplan` och hålls aktuella enligt [CONTRIBUTING.md](CONTRIBUTING.md).

Hela planen och alla regler finns i [AGENTS.md](AGENTS.md).

### Juridiska krav (Sverige)

Systemet byggs för att uppfylla bokföringslagen (BFL), BFNAR 2013:2 (systemdokumentation och behandlingshistorik), Skatteverkets momsregler och kravet att spara räkenskapsinformation i sju år. Hur systemet faktiskt fungerar beskrivs i [systemdokumentationen](docs/systemdokumentation/README.md). Frågor som ännu inte är juridiskt kontrollerade är markerade med `TODO(legal-verify)` och listade där.

## Installation

Den här guiden förutsätter inga förkunskaper. Följ stegen uppifrån och ned; varje steg säger vad du ska se när det har gått rätt.

### Vad finns i appen i dag?

Var medveten om var projektet står innan du installerar:

- **Fungerar:** allt under [Funktioner](#funktioner) ovan.
- **Inte byggt ännu:** det som står under [På väg](#på-väg).

### 1. Installera verktygen (en gång per dator)

Du behöver PHP 8.4 eller senare, Composer, Node.js 20 eller senare samt PostgreSQL 16 eller senare.

**Enklast på Mac och Windows: [Laravel Herd](https://herd.laravel.com)**

1. Ladda ned och installera Herd. Då får du PHP, Composer och Node.js på en gång.
2. Du behöver även PostgreSQL:
   - **Herd Pro:** öppna Herd → *Services* → *+* → välj **PostgreSQL** → starta tjänsten. Notera **porten** som står bredvid (oftast `5432`).
   - **Gratisversionen av Herd:** installera [DBngin](https://dbngin.com) (gratis), skapa en PostgreSQL-tjänst och tryck *Start*. Användarnamnet och porten står i DBngin.

**Linux eller utan Herd:** installera `php` (8.4+, med tilläggen `pdo_pgsql`, `mbstring`, `xml`, `curl`, `zip`, `bcmath`, `intl`), [Composer](https://getcomposer.org/download/), [Node.js](https://nodejs.org) och `postgresql` via din pakethanterare.

Kontrollera i Terminalen att allt finns:

```bash
php -v        # ska visa 8.4 eller högre
composer -V
node -v       # ska visa v20 eller högre
psql --version  # ska visa 16 eller högre
```

### 2. Hämta koden

Med Herd: lägg projektet i mappen `~/Herd` så får det automatiskt adressen `http://nonox.test`.

```bash
cd ~/Herd                                   # utan Herd: valfri mapp
git clone https://github.com/STAFE-GROUP-AB/nonox.git
cd nonox
```

> Mappnamnet styr adressen i Herd: mappen `nonox` blir `http://nonox.test`.

### 3. Skapa databasen

Först behöver du veta vilket **användarnamn** din PostgreSQL har:

- **Herd Pro:** oftast samma som ditt användarnamn på datorn. Kör `whoami` i Terminalen så ser du det.
- **DBngin, Docker och Linux:** oftast `postgres`.

Skapa sedan databasen (byt `DITT_ANVÄNDARNAMN` mot det du fick fram ovan):

```bash
psql -h 127.0.0.1 -p 5432 -U DITT_ANVÄNDARNAMN -d postgres -c "CREATE DATABASE nonox;"
```

Svaret `CREATE DATABASE` betyder att det gick bra. Byt `5432` mot porten från steg 1 om den är en annan.

Föredrar du ett grafiskt program går det lika bra att skapa databasen `nonox` i TablePlus, Postico eller liknande.

> Osäker? Hoppa vidare. Startsidan i steg 5 kontrollerar databasen och skriver ut exakt vilket kommando som saknas.

### 4. Installera appen

```bash
composer install
cp .env.example .env
```

Öppna nu filen `.env` i en textredigerare. Den är inställd för en server, så ändra först fyra rader för din egen dator:

```dotenv
APP_ENV=local        # guiden för första start och automatisk inloggningskod fungerar bara lokalt
APP_DEBUG=true       # visar felets detaljer i webbläsaren, aldrig på en server
OTP_AUTOFILL=true    # fyller i inloggningskoden åt dig
SESSION_SECURE_COOKIE=false  # inloggningen fungerar då över http://….test; en server använder alltid https
```

`OTP_AUTOFILL=true` hoppar också över passkey-steget lokalt, eftersom passkeys kräver en säker adress och `http://….test` inte är det. Vill du prova passkeys lokalt: sätt `PASSKEYS_SKIP_LOCALLY=false` och öppna NONOX på `http://localhost:8000` (`php artisan serve`, med `APP_URL=http://localhost:8000`).

Fyll sedan i ditt användarnamn från steg 3 på raden `DB_USERNAME`:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432        # ändra om din PostgreSQL har en annan port
DB_DATABASE=nonox
DB_USERNAME=postgres  # byt mot ditt användarnamn från steg 3
DB_PASSWORD=        # fyll i om din PostgreSQL har lösenord
```

Kör sedan installationen. Ett kommando gör resten:

```bash
composer setup
```

Det skapar applikationsnyckeln och nyckeln till aktiebokens hashkedja (`NONOX_REGISTER_HASH_KEY`, som aldrig får bytas), bygger alla tabeller och bygger webbsidans utseende. Det tar någon minut första gången. Allt har gått rätt om det sista som skrivs ut är `✓ built in …`.

### 5. Öppna appen

- **Med Herd:** gå till **http://nonox.test** i webbläsaren. Klart, ingen server behöver startas.
- **Utan Herd:** kör `php artisan serve` och gå till **http://localhost:8000**. Låt Terminalfönstret vara öppet så länge du använder appen. Ändra också `APP_URL=http://localhost:8000` i `.env`.

Första gången möts du av en **guide i tre steg**:

1. **Ditt företag:** namn, organisationsnummer, företagsform, moms och när räkenskapsåret börjar.
2. **Du:** ditt namn och din e-postadress. Det är den adressen du loggar in med.
3. **Bekräfta e-posten** med en kod. På din egen dator fylls koden i automatiskt.

Sedan är du inne i ditt företag. Saknas något tekniskt (till exempel databasen) förklarar startsidan i stället vad som är fel och visar exakt en rad att klistra in i Terminalen.

När systemet är installerat visar `/` en **publik startsida** (även innan första användaren finns; en ny e-postadress skapar ett konto) om NONOX för den som inte är inloggad, med länken *Logga in* uppe till höger. Vill du att besökare hamnar direkt på inloggningen, till exempel på en byrås egen installation, sätter du `NONOX_LANDING_PAGE=false` i `.env`. Den publika versionen körs på https://nonox.app. Kontaktlänk, villkor, integritetspolicy och företagsnamn i sidfoten ställs in med `NONOX_CONTACT_URL`, `NONOX_TERMS_URL`, `NONOX_PRIVACY_URL`, `NONOX_COMPANY_NAME` och `NONOX_COMPANY_ORG_NUMBER`. Länkar som saknas visas inte.

> Guiden går bara att använda på en lokal installation (`APP_ENV=local`) som inte har några användare ännu. På en server kan ingen utomstående alltså ta över en nyinstallerad version.

### Så loggar du in

Det finns inga lösenord. Du skriver din e-postadress, får en kod med åtta siffror i mejlet och skriver in den. Är adressen ny skapas ett konto, och du får sedan skapa ditt företag på sidan *Kom igång*.

**Lokalt är det ett klick.** När `APP_ENV=local` och `OTP_AUTOFILL=true` (de rader du ändrade i steg 4) och `APP_URL` pekar på `localhost` eller en `.test`-adress är e-postfältet redan ifyllt med din adress, och koden fylls i och kontrolleras automatiskt.

Vill du logga in med en annan adress lokalt hamnar koden i loggfilen, eftersom `MAIL_MAILER=log`:

```bash
grep -A30 "Subject: Din inloggningskod" storage/logs/laravel.log | grep -oE "\b[0-9]{8}\b" | tail -1
```

> ⚠️ Sätt aldrig `APP_ENV=local` på en server som nås från internet. På en server behöver du riktig e-post (`MAIL_MAILER=smtp` med uppgifter från din e-postleverantör), annars kommer koderna aldrig fram.

### Köra NONOX på en server

`.env.example` är redan inställd för en server (`APP_ENV=production`, `APP_DEBUG=false`, `OTP_AUTOFILL=false`). Ändra inte de raderna där. Det du behöver fylla i:

- `APP_URL` med serverns riktiga adress (`https://…`).
- Riktig e-post, till exempel `MAIL_MAILER=smtp` eller `mailgun`. Med `log` kommer inga inloggningskoder fram.
- **Bakom en proxy eller CDN** (till exempel Cloudflare med orange moln, eller en lastbalanserare): skriv proxyns adressintervall, kommaseparerade, i `TRUSTED_PROXIES`. Annars ser NONOX proxyns adress i stället för besökarens, och spärrarna mot för många inloggningsförsök slår mot alla besökare samtidigt. För Cloudflare finns intervallen på https://www.cloudflare.com/ips/. Lämnas raden tom litar NONOX inte på någon proxy, vilket är rätt när ingen proxy används. Skriv aldrig `*` om servern också går att nå utan proxyn, för då kan vem som helst ange sin egen adress.
- För det öppna API:t (modulen NONOX API): kör `php artisan passport:keys` en gång, eller sätt `PASSPORT_PRIVATE_KEY` och `PASSPORT_PUBLIC_KEY`. Utan nycklar går modulen inte att slå på. Appar registreras med `php artisan connect:app "Namn" https://app.example/callback`. Gränserna för antal anrop och tokens livslängd ställs in med `NONOX_CONNECT_*`, se `.env.example` och [docs/api](docs/api/README.md). API-nycklar och tokens fungerar bara mot `/api/v1`, aldrig mot vanliga sidor.
- För SFTP för SIE-filer (frivilligt): installera SFTPGo enligt [deploy/sftpgo/README.md](deploy/sftpgo/README.md) och sätt `NONOX_SFTPGO_HOOK_SECRET`, `NONOX_SFTP_HOST` och `NONOX_SFTP_ROOT` (se `.env.example`). Utan dem är SFTP avstängt.
- För att hämta företagsuppgifter med organisationsnumret (frivilligt): läs in företagsregistret enligt nästa punkt, vilket räcker för aktiebolag, föreningar och andra juridiska personer (`COMPANY_REGISTRY_LOCAL` är på av sig själv lokalt och i tester, och sätts till `true` på en driftad server). Som reserv, och för enskilda firmor, kan du anmäla dig som API-kund hos Bolagsverket för *API för värdefulla datamängder* (gratis), och sätta `COMPANY_REGISTRY_DRIVER=bolagsverket`, `BOLAGSVERKET_CLIENT_ID`, `BOLAGSVERKET_CLIENT_SECRET` och `BOLAGSVERKET_ENVIRONMENT` (`test` eller `prod`). Har servern varken registret eller uppgifter från Bolagsverket syns inte knappen *Hämta uppgifter*. Se [ADR-035](docs/adr/ADR-035-company-lookup.md).
- För att prospektera i CRM (frivilligt): läs in företagsregistret ur SCB:s och Bolagsverkets öppna data med `php artisan registry:import scb-bulk` och sedan `php artisan registry:import bolagsverket-bulk` (gratis, ingen nyckel, några minuter, cirka 1,2 miljoner juridiska personer), och sätt `COMPANY_REGISTER_IMPORT=true` för att uppdatera varje vecka. Med en egen API-nyckel från SCB (gratis, sök på registreraafr.scb.se, `SCB_AFR_API_KEY`) kommer storleksklass, län, kommun och spärrar med (`registry:import scb-api`). Se [ADR-047](docs/adr/ADR-047-crm-prospecting.md).
- För att kontrollera iXBRL-årsredovisningen mot Bolagsverkets taxonomi (frivilligt): kör `scripts/fetch-xbrl-taxonomy.sh`. Den hämtar det fastlåsta taxonomipaketet, kontrollerar SHA-256 och skriver ut mappen, som du sätter som `BOLAGSVERKET_TAXONOMY_DIR`. Se [ADR-058](docs/adr/ADR-058-digital-annual-report.md).
- För kundportalen (modulen Kundportal, ADR-075): en kö som körs i bakgrunden, till exempel `QUEUE_CONNECTION=redis` eller `database` med `php artisan queue:work` (eller Horizon) igång. Med `QUEUE_CONNECTION=sync` går modulen inte att slå på, eftersom inloggningskoden då skickas medan sidan svarar och svarstiden skulle avslöja vilka adresser som har en kundportal. Modulen slås dessutom på först med `NONOX_CUSTOMER_PORTAL=true`, när juristgranskningen är klar (se [docs/juridik/kundportal-utkast.md](docs/juridik/kundportal-utkast.md)). Efter en uppdatering med kundportalen: kör `npm run build`, eftersom `resources/js/portal.js` är en egen ingång i Vite.

- För Prova utan att registrera (frivilligt, avstängt från början): demon ligger i en egen databas. Skapa databasen `<huvuddatabasen>_demo` (exakt det namnet, på samma server) och kör `php artisan migrate --force --database=demo` vid **varje** uppdatering, efter den vanliga `migrate`. Kör en arbetare för demokön, `php artisan queue:work demo`, om köerna inte är `sync`. Sätt `TRUSTED_PROXIES` rätt (se ovan) innan du slår på funktionen, annars räknas alla besökare som en enda dator i begränsningen. Slå på den i /hq under Inställningar först när du har bekräftat att demodatabasen får tömmas: `demo:prune` bygger den på nytt när inga demor är igång. Se [ADR-077](docs/adr/ADR-077-try-without-registering.md) och [docs/drift/demodatabasen.md](docs/drift/demodatabasen.md).

- **Separata databasroller (rekommenderas):** låt programmet logga in som en roll som inte äger tabellerna, så att ingen kod som körs i NONOX kan stänga av skydden för bokförda verifikationer. Skapa rollerna med `database/roles/roles.sql`, sätt `DB_USERNAME=nonox_app` och `DB_MIGRATION_USERNAME=nonox_owner` och kör migreringarna med `php artisan migrate --force --database=pgsql_owner` som en egen Unix-användare. Ägarens lösenord ska aldrig stå i `.env`: ägaren loggar in med peer-autentisering, eller får lösenordet bara i migreringskommandots miljö. Steg för steg, även för en befintlig databas: [docs/drift/databasroller.md](docs/drift/databasroller.md). `php artisan nonox:doctor` kontrollerar resultatet. Utan `DB_MIGRATION_USERNAME` används en enda användare som förut.

Kör `php artisan config:cache` efter varje ändring i `.env` på servern.

### Uppdatera till senaste versionen

```bash
git pull
composer install
php artisan migrate        # med separata databasroller: php artisan migrate --database=pgsql_owner
php artisan migrate --database=demo   # bara om du kör Prova utan att registrera
npm install && npm run build
```

Kör du NONOX på din egen dator (`APP_ENV=local`) och öppnar sidan på samma dator kan du i stället klicka på **Uppdatera databasen nu** när startsidan säger att databasen behöver göras i ordning. Knappen kör bara `php artisan migrate`, aldrig något som tömmer databasen, och finns inte på en server.

### Felsökning

| Felmeddelande | Orsak och lösning |
|---|---|
| `Connection refused` | PostgreSQL är inte startat, eller fel port i `.env`. Starta PostgreSQL i Herd/DBngin och kontrollera `DB_PORT`. |
| `database "nonox" does not exist` | Databasen är inte skapad. Gör steg 3. |
| `role "…" does not exist` | Fel användarnamn. Ändra `DB_USERNAME` i `.env` (se steg 3). |
| `password authentication failed` | Fel lösenord. Fyll i `DB_PASSWORD` i `.env`. |
| `Please provide a valid cache path` | Mapparna under `storage/` saknas. Kör `mkdir -p storage/framework/{cache/data,sessions,views} storage/logs` och försök igen. |
| `Vite manifest not found` | CSS/JS är inte byggt. Kör `npm install && npm run build`. |
| `nonox.test` öppnar inte | Projektet ligger inte i en mapp som Herd bevakar. Flytta det till `~/Herd`, eller kör `herd link nonox` i projektmappen. |
| Sidan visar bara ett fel utan detaljer | Läs `storage/logs/laravel.log`, där står det verkliga felet. |
| Något är konstigt efter en uppdatering | Kör `php artisan optimize:clear`. |

## Dokumentation

- [Systemdokumentation](docs/systemdokumentation/README.md) – hur bokföringen fungerar, som bokföringslagen kräver. Uppdateras med varje ändring.
- [Beslut (ADR)](docs/adr/) – varför systemet är byggt som det är: verifikationer, SIE, kostnadsställen, rapporter och moms.
- [Manual](https://nonox.app/manual) – manualen för användare: kom igång, bokföring, fakturor, moms, bokslut, lön och en egen del för anställda (Min sida och personalliggaren), med sök. Artiklarna skrivs i Markdown i [docs/manual/sv](docs/manual/sv) enligt [skrivreglerna](docs/manual/SKRIVREGLER.md). Knappen **Hjälp** i appen öppnar artikeln om sidan du står på.
- [Företagsguiden](https://nonox.app/foretagsguiden) – guiden till att starta och driva företag, med källor. Artiklarna och startplanen skrivs i [docs/foretagsguiden](docs/foretagsguiden) enligt [skrivreglerna](docs/foretagsguiden/SKRIVREGLER.md), och varje artikel måste ha källor från en myndighet eller lagtexten.
- [Utvecklare och API](https://nonox.app/utvecklare) – den publika utvecklarwebben för NONOX API: guider, en referens som genereras från [docs/api/openapi.yaml](docs/api/openapi.yaml), kodexempel och [ändringar](docs/api/CHANGELOG.md). Guiderna ligger i [docs/api/guider](docs/api/guider), på svenska och engelska.
- [Branschsidor](docs/branscher/README.md) – sidorna per bransch på [nonox.app/branscher](https://nonox.app/branscher), deras adresser och reglerna för innehållet. Funktionerna de nämner kontrolleras mot listan ovan.
- [AGENTS.md](AGENTS.md) – specifikationen och reglerna för alla som bidrar, människor som AI.

## Säkerhet

- Varje företag ser bara sina egna uppgifter. Det prövas för varje tabell i en egen testsvit.
- Inloggning med engångskod via e-post, inga lösenord. Koderna har åtta siffror, sparas bara som kontrollvärden, gäller i 10 minuter och en gång.
- Den som kan se sjukfrånvaro, lönebesked eller fullständiga personnummer bekräftar dessutom inloggningen med en passkey (fingeravtryck, ansiktsigenkänning eller skärmlås). Ägaren kan kräva passkey för alla i företaget. Se [ADR-029](docs/adr/ADR-029-passkeys.md).
- Bokförda verifikationer och behandlingshistoriken kan inte ändras, och en kedja av kontrollsummor kontrolleras varje natt.
- Filer och personnummer krypteras, och en strikt innehållspolicy stoppar skript från andra adresser.
- Säkerhetskopiorna återställs och kontrolleras varje vecka. Kör du själv gör `scripts/restore-test.sh` samma sak för dina kopior, se [säkerhetskopiering](docs/gdpr/sakerhetskopiering.md#återställningstest).
- Driftläget visas på en offentlig [statussida](https://nonox.app/status), och hur du rapporterar en sårbarhet står i [SECURITY.md](SECURITY.md) och i `/.well-known/security.txt` (RFC 9116). Kör du själv anger du säkerhetskontakten under HQ → Inställningar, se [ADR-078](docs/adr/ADR-078-status-page-and-security-policy.md).
- Varje [release](https://github.com/STAFE-GROUP-AB/nonox/releases) har en förteckning över programvarukomponenterna (SBOM, CycloneDX) som bilaga.

Den senaste granskningen, med betyg per område och det som återstår, finns på [nonox.app/sakerhet](https://nonox.app/sakerhet). Hittar du en säkerhetsbrist? Följ [SECURITY.md](SECURITY.md) och rapportera den där, inte i ett öppet ärende. Dataskydd och juridik: [docs/gdpr](docs/gdpr/README.md) och [docs/juridik](docs/juridik/regelverk.md).

## Utveckling

### Köra tester

Testerna körs med [Pest](https://pestphp.com) mot en **egen** PostgreSQL-databas, `nonox_test`, så att dina riktiga data aldrig rörs. Varje test körs i en transaktion som rullas tillbaka efteråt.

Skapa testdatabasen och bygg tabellerna en gång:

```bash
psql -h 127.0.0.1 -p 5432 -U DITT_ANVÄNDARNAMN -d postgres -c "CREATE DATABASE nonox_test;"
DB_DATABASE=nonox_test php artisan migrate --force
```

Kör `DB_DATABASE=nonox_test php artisan migrate --force` igen när nya migrationer har tillkommit.

Taxonomitestet för iXBRL-årsredovisningen hoppas över om `BOLAGSVERKET_TAXONOMY_DIR` saknas. CI kör det alltid. Lokalt: `BOLAGSVERKET_TAXONOMY_DIR="$(scripts/fetch-xbrl-taxonomy.sh)" DB_DATABASE=nonox_test vendor/bin/pest tests/Feature/AnnualReport/IxbrlAnnualReportTest.php`.

### Demoföretag per bransch

Ett påhittat demoföretag för varje branschsida (restaurang, café, butik, frisör, hantverkare, tillverkande företag, konsult, redovisningsbyrå och ekonomikonsult), med årets bokföring fram till i går: dagsrapporter eller kundfakturor (med ROT och omvänd betalningsskyldighet hos hantverkaren), leverantörsfakturor med attest och betalning, löner, momsdeklarationer, anställda och personalliggare. Tillverkningsdemot är ett möbelsnickeri med stycklistor, tillverkningsorder, planering och storskärm. Byråerna är kopplade till sina kundföretag.

Lägg dem i en egen databas, så att de inte blandas med riktiga företag:

```bash
DB_DATABASE=nonox_demo php artisan migrate --force
DB_DATABASE=nonox_demo php artisan db:seed --class=IndustryDemoSeeder --force
```

Seedern tar ett par minuter och lägger bara till: ett företag som redan finns hoppas över. Den vägrar köra i produktion. Företagen ägs av den påhittade Anna Andersson (`anna.andersson@example.test`), som också syns i manualens skärmbilder. Du loggar in med `ADMIN_EMAIL`, som läggs till som administratör i alla demoföretag. Byråerna ägs av `redovisningsbyra@example.test` och `ekonomikonsult@example.test`. Alla namn och organisations- och personnummer är påhittade; datan finns i `database/seeders/Demo/DemoIndustries.php`.

### Skärmbilder till manualen

Bilderna i manualen tas från demoföretagen, aldrig från riktiga data. Vilka sidor som fotograferas står i `docs/manual/skarmbilder.yaml`. Kör appen mot demodatabasen med en egen cache, och ta bilderna i ett annat fönster:

```bash
cd public && DB_DATABASE=nonox_demo CACHE_STORE=array OTP_AUTOFILL=false PASSKEYS_SKIP_LOCALLY=true APP_URL=http://127.0.0.1:8123 PHP_CLI_SERVER_WORKERS=6 \
  php -S 127.0.0.1:8123 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
DB_DATABASE=nonox_demo php artisan manual:screenshots              # alla
DB_DATABASE=nonox_demo php artisan manual:screenshots --only=lon/  # bara ett avsnitt
```

Bilderna av aktieboken och kundportalen kräver att seedern och appen körs med `NONOX_REGISTER_HASH_KEY` (en egen nyckel för demodatabasen, `php artisan share-register:hash-key`) och `NONOX_CUSTOMER_PORTAL=true`; utan dem hoppar seedern över de delarna. Bilden av Prova utan att registrera kräver att demon är påslagen i /hq i demodatabasen.

Använd `php -S` och inte `php artisan serve`, som inte för vidare `DB_DATABASE` till webbservern. En bild sparas bara om demoföretagets namn står på sidan och din `ADMIN_EMAIL` inte gör det. Bilderna hamnar i `public/bilder/manual` som WebP. Kommandot behöver Google Chrome (eller `CHROME_PATH`) och Node.

### Kvalitetskontroll

Samma tre kontroller som körs i GitHub Actions vid varje push:

```bash
composer check      # alla tre i följd
composer lint       # kodstil (Pint)
composer analyse    # statisk analys (Larastan, nivå 8)
composer test       # tester (Pest)
npm test            # fakturaradernas uträkning i webbläsaren (Node)
```

Rätta kodstilen automatiskt med `./vendor/bin/pint`.

### Mobilen

Allt ska fungera på en telefon. `npm run check:mobile` öppnar sidorna i en riktig webbläsare i tre storlekar (iPhone 390 px, liten Android 360 px och iPad på höjden 768 px) och misslyckas om någon sida går att skrolla i sidled. En bred tabell ska skrolla inuti sitt kort, inte göra hela sidan bredare.

Skriptet loggar in via `/logga-in`, så kör det mot en lokal installation med `APP_ENV=local` och `OTP_AUTOFILL=true`. Det behöver Playwright, som inte är ett beroende i projektet:

```bash
npm install --no-save playwright && npx playwright install chromium
php artisan serve
npm run check:mobile                                       # mot http://127.0.0.1:8000
BASE_URL=http://oss.test npm run check:mobile              # mot en annan adress
ROUTES="/fakturor/ny /verifikationer/ny" npm run check:mobile  # bara vissa sidor
CHROME_PATH="/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" npm run check:mobile
```

Sidor med id (en viss faktura eller verifikation) läggs till med `ROUTES` när det finns data att visa. Radredigerarna på fakturor, offerter, order, avtal, leverantörsfakturor och verifikationer är en tabell på större skärmar och ett kort per rad på telefonen; `tests/Feature/MobileLayoutTest.php` kontrollerar att det är så.

### Bygga Assets

```bash
# Utveckling (watch mode)
npm run dev

# Produktion
npm run build
```

## Principer

### Grundprinciper

1. **Deterministisk** - Samma input ger alltid samma output
2. **Testbar** - All affärslogik ska kunna testas
3. **Dokumenterad** - Tydlig dokumentation för alla funktioner
4. **Append-only** - Dataändringar som påverkar bokföring raderas aldrig

### Vad Systemet INTE Är

Medvetet utanför scope:

- ❌ ERP-system
- ❌ CRM
- ❌ Flera lager mellan företag. Lager och tillverkning finns som moduler, se ovan.
- ❌ Kassasystem. NONOX bokför kassans dagsrapporter och SIE-filer, se Inkorg ovan, men sköter inte försäljningen.
- ❌ Inkasso

## Bidra

Alla är välkomna att skicka in pull requests. Läs [CONTRIBUTING.md](CONTRIBUTING.md) först: där står hur du sätter upp projektet, hur koden ska skrivas och vad som ska vara klart innan ett bidrag kan slås ihop. Reglerna som aldrig får brytas, till exempel att en bokförd verifikation aldrig ändras, finns i [AGENTS.md](AGENTS.md).

Pull requests granskas och slås ihop av projektets team. Varje version publiceras som en [release](https://github.com/STAFE-GROUP-AB/nonox/releases) med en tagg och en beskrivning av vad som ändrats.

> **Bygg tråkigt. Bygg korrekt. Bygg transparent.**

## Egen drift eller driftad tjänst

Du kan köra NONOX själv gratis, enligt licensen, och ansvarar då själv för drift, säkerhetskopior och personuppgifter. Eller så låter du oss sköta driften på [nonox.app](https://nonox.app), med avtal och personuppgiftsbiträdesavtal. Skillnaden beskrivs på [nonox.app/egen-drift](https://nonox.app/egen-drift).

## Licens

NONOX är licensierat under **GNU Affero General Public License v3.0 (AGPL-3.0)**, se [LICENSE](LICENSE). Du får använda, ändra och dela systemet fritt. Kör du en ändrad version som en tjänst åt andra måste du göra din källkod tillgänglig för dem på samma villkor.

---

<div align="center">

Utvecklat av [Stafe Development AB](https://stafegroup.com), en del av Stafe Group AB · [nonox.app](https://nonox.app)

</div>
