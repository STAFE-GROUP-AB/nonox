<?php

declare(strict_types=1);

namespace App\Support\Landing;

use InvalidArgumentException;

/**
 * The single list of what NONOX does on the public pages, and whether it is
 * built (live) or still coming (soon). Every public page that names a
 * feature refers to it by its key here, and a test checks each key against
 * the README: a live feature's "readme" text must stand under "Funktioner"
 * before "På väg", a soon feature's under "På väg". So the pages, the README
 * and this list cannot drift apart without a failing test.
 */
final class Features
{
    public const string LIVE = 'live';

    public const string SOON = 'soon';

    /**
     * @var array<string, array{name: string, status: string, readme: string, module?: string}>
     */
    private const array FEATURES = [
        'vouchers' => ['name' => 'Verifikationer som aldrig kan ändras', 'status' => self::LIVE, 'readme' => 'En bokförd verifikation kan aldrig ändras'],
        'templates' => ['name' => 'Konteringsmallar', 'status' => self::LIVE, 'readme' => 'konteringsmallar och underlag'],
        'reports' => ['name' => 'Rapporter per period och kostnadsställe', 'status' => self::LIVE, 'readme' => 'huvudbok, kontoanalys och verifikationslista per period och kostnadsställe'],
        'cost_centres' => ['name' => 'Kostnadsställen och projekt', 'status' => self::LIVE, 'readme' => 'kostnadsställen och projekt'],
        'budget' => ['name' => 'Budget och rullande prognos per konto och månad, mot utfall', 'status' => self::LIVE, 'readme' => 'budget per resultatkonto och månad'],
        'project_results' => ['name' => 'Projektresultat mot budget och kalkyl', 'status' => self::LIVE, 'readme' => 'täckningsbidrag och marginal per projekt'],
        'analysis' => ['name' => 'Analys med pivot och drill-down', 'status' => self::LIVE, 'readme' => 'egna frågor till bokföringsrader, budget, kund- och leverantörsfakturor och sammanräknad lön'],
        'project_wip' => ['name' => 'Pågående projekt och faktureringsplan', 'status' => self::LIVE, 'readme' => 'upparbetat men ej fakturerat och fakturerat i förskott på projekt'],
        'vat_return' => ['name' => 'Momsdeklaration som fil', 'status' => self::LIVE, 'readme' => 'Momsdeklaration med fil till Skatteverket'],
        'eu_reports' => ['name' => 'Periodisk sammanställning, OSS och VIES', 'status' => self::LIVE, 'readme' => 'periodisk sammanställning, underlag för OSS i kronor och euro'],
        'bank_reconciliation' => ['name' => 'Bankavstämning', 'status' => self::LIVE, 'readme' => 'Bankavstämning, periodiseringar, anläggningsregister'],
        'accruals_assets' => ['name' => 'Periodiseringar och anläggningsregister', 'status' => self::LIVE, 'readme' => 'periodiseringar, anläggningsregister med avskrivningar'],
        'year_end' => ['name' => 'Bokslut, årsredovisning K2 och INK2', 'status' => self::LIVE, 'readme' => 'årsredovisning enligt K2 som PDF, och inkomstdeklaration 2 som SRU-filer'],
        'k3_annual_report' => ['name' => 'Årsredovisning enligt K3 för mindre aktiebolag (förhandsversion, beta)', 'status' => self::LIVE, 'readme' => 'förhandsversion (beta) av årsredovisningen'],
        'ne_return' => ['name' => 'NE-bilaga för enskild firma som SRU-fil, när årets satser är kontrollerade', 'status' => self::SOON, 'readme' => 'NE-bilagan för enskild firma som SRU-fil, när årets satser har kontrollerats av en människa'],
        'ink4_return' => ['name' => 'Inkomstdeklaration 4 för handelsbolag', 'status' => self::LIVE, 'readme' => 'Inkomstdeklaration 4 för handelsbolag med INK4DU per delägare'],
        'invoices' => ['name' => 'Fakturor med OCR-nummer', 'status' => self::LIVE, 'readme' => 'Fakturor med OCR-nummer, PDF och utskick via e-post'],
        'quotes_orders' => ['name' => 'Offerter och order', 'status' => self::LIVE, 'readme' => 'Offerter och order som blir fakturor'],
        'sales_dimensions' => ['name' => 'Kostnadsställe och projekt på fakturor', 'status' => self::LIVE, 'readme' => 'Kostnadsställe och projekt på fakturarader, offerter och order'],
        'recurring_invoices' => ['name' => 'Avtalsfakturering', 'status' => self::LIVE, 'readme' => 'avtalsfakturering varje månad, kvartal, halvår eller år'],
        'reminders_credit' => ['name' => 'Kreditfakturor och påminnelser', 'status' => self::LIVE, 'readme' => 'kreditfakturor och påminnelser'],
        'incoming_payments' => ['name' => 'Inbetalningar matchas på OCR', 'status' => self::LIVE, 'readme' => 'läses in och matchas på OCR-numret'],
        'rot_rut' => ['name' => 'ROT- och RUT-avdrag', 'status' => self::LIVE, 'readme' => 'ROT- och RUT-avdrag'],
        'construction_reverse_charge' => ['name' => 'Omvänd betalningsskyldighet för byggtjänster', 'status' => self::LIVE, 'readme' => 'omvänd betalningsskyldighet för byggtjänster'],
        'eu_invoices' => ['name' => 'Fakturor till andra EU-länder och export', 'status' => self::LIVE, 'readme' => 'fakturor till andra EU-länder och export med rätt konto, momsruta och fakturatext'],
        'supplier_invoices' => ['name' => 'Leverantörsfakturor med attest', 'status' => self::LIVE, 'readme' => 'attest av en annan person än den som registrerade'],
        'payment_files' => ['name' => 'Betalfiler till banken', 'status' => self::LIVE, 'readme' => 'Betalfiler till banken (ISO 20022 pain.001)'],
        'eu_purchases' => ['name' => 'Inköp från andra EU-länder', 'status' => self::LIVE, 'readme' => 'Kreditnotor från leverantörer, inköp från andra EU-länder'],
        'mobile_check_in' => ['name' => 'Mobil incheckning', 'status' => self::LIVE, 'readme' => 'med kod, personlig QR-kod eller mobil incheckning', 'module' => 'Personalliggare'],
        'registers' => ['name' => 'Kunder, artiklar och leverantörer', 'status' => self::LIVE, 'readme' => 'Kunder, artiklar och leverantörer med pris, moms och konto'],
        'units' => ['name' => 'Enheter på artiklar med exakta omräkningar', 'status' => self::LIVE, 'readme' => 'ett enhetsregister för hela företaget'],
        'price_lists' => ['name' => 'Prislistor, kampanjer och kundgrupper', 'status' => self::LIVE, 'readme' => 'kampanjer med start och slut, och kanallistor för kassan eller kundportalen'],
        'price_agreements' => ['name' => 'Prisavtal med kunder som signeras med namnteckning', 'status' => self::LIVE, 'readme' => 'gör du ett avtal om en kunds priser för en period'],
        'company_lookup' => ['name' => 'Företagsuppgifter med organisationsnumret', 'status' => self::LIVE, 'readme' => 'namn, adress och företagsform hämtas ur NONOX företagsregister'],
        'payroll' => ['name' => 'Lön med skattetabeller', 'status' => self::LIVE, 'readme' => 'Skatteverkets skattetabeller, månads- och timlön', 'module' => 'Lön'],
        'hourly_pay' => ['name' => 'Timlön från godkända tidrapporter', 'status' => self::LIVE, 'readme' => 'Timlön räknas från godkända tidrapporter, även från personalliggaren', 'module' => 'Lön'],
        'payroll_file_import' => ['name' => 'Löneunderlag från schemasystem (PAXml)', 'status' => self::LIVE, 'readme' => 'Löneunderlag från schemasystem som PAXml eller CSV', 'module' => 'Lön'],
        'agreements' => ['name' => 'Kollektivavtal i lönen', 'status' => self::LIVE, 'readme' => 'Kollektivavtal i lönen: avtalets värden som versionerad data med källa', 'module' => 'Avtal'],
        'young_employer_contributions' => ['name' => 'Arbetsgivaravgifter med sänkningen för unga', 'status' => self::LIVE, 'readme' => 'arbetsgivaravgifter med sänkningen för unga', 'module' => 'Lön'],
        'vacation_sick_pay' => ['name' => 'Semester och sjuklön', 'status' => self::LIVE, 'readme' => 'Semester enligt semesterlagen', 'module' => 'Lön'],
        'travel_expenses' => ['name' => 'Traktamente, milersättning, körjournal och utlägg', 'status' => self::LIVE, 'readme' => 'traktamente och milersättning med körjournal, tjänstepension, utlägg med kvitto', 'module' => 'Lön'],
        'agi' => ['name' => 'Arbetsgivardeklaration (AGI)', 'status' => self::LIVE, 'readme' => 'Arbetsgivardeklaration (AGI) som XML', 'module' => 'Lön'],
        'employee_portal' => ['name' => 'Min sida för anställda', 'status' => self::LIVE, 'readme' => 'Min sida för anställda: lönebesked, sjukanmälan', 'module' => 'Lön'],
        'staff_ledger' => ['name' => 'Personalliggare med kiosk', 'status' => self::LIVE, 'readme' => 'in- och utcheckning i en kiosk på en surfplatta, som fungerar även utan internet', 'module' => 'Personalliggare'],
        'planning' => ['name' => 'Schema med lönekostnad', 'status' => self::LIVE, 'readme' => 'Schema med lönekostnad: veckovy och dagvy', 'module' => 'Planering'],
        'planning_payroll' => ['name' => 'Schema och personalliggare blir löneunderlag', 'status' => self::LIVE, 'readme' => 'Schema och personalliggare blir löneunderlag', 'module' => 'Planering'],
        'planning_staffing' => ['name' => 'Lönekostnad i procent av försäljningen', 'status' => self::LIVE, 'readme' => 'lönekostnad i procent av försäljningen ur bokföringen', 'module' => 'Planering'],
        'planning_self_service' => ['name' => 'Mitt schema, öppna pass och byten på Min sida', 'status' => self::LIVE, 'readme' => 'Min sida visar mitt schema, lediga pass att ta, byten och kalenderlänk', 'module' => 'Planering'],
        'planning_demand' => ['name' => 'Bemanningsbehov från försäljningen', 'status' => self::LIVE, 'readme' => 'Bemanningsbehov: en uppskattad prognos för försäljningen', 'module' => 'Planering'],
        'planning_budget' => ['name' => 'Budget för personalkostnad per vecka', 'status' => self::LIVE, 'readme' => 'Budget för personalkostnad: per vecka', 'module' => 'Planering'],
        'planning_proposals' => ['name' => 'Schemaförslag för öppna pass och bemanningsbehovet', 'status' => self::LIVE, 'readme' => 'Schemaförslag: NONOX föreslår vem som ska ta de öppna passen', 'module' => 'Planering'],
        'planning_absence' => ['name' => 'Godkänd frånvaro syns i schemat', 'status' => self::LIVE, 'readme' => 'Frånvaro i schemat: godkänd frånvaro visas som Frånvarande', 'module' => 'Planering'],
        'planning_tasks' => ['name' => 'Uppgifter på passen som personalen bockar av', 'status' => self::LIVE, 'readme' => 'Uppgifter på passen: återkommande uppgifter', 'module' => 'Planering'],
        'planning_messages' => ['name' => 'Meddelanden till personalen med läst och bekräftat', 'status' => self::LIVE, 'readme' => 'Meddelanden till personalen: skriv till personen på ett pass', 'module' => 'Planering'],
        'planning_cost_centres' => ['name' => 'Pass på kostnadsställen, ända in i lönen', 'status' => self::LIVE, 'readme' => 'Kostnadsställen på passen: avdelningen och passet kan ha ett kostnadsställe', 'module' => 'Planering'],
        'planning_chain' => ['name' => 'Schema över flera företag', 'status' => self::LIVE, 'readme' => 'Schema över företag: veckan för alla företag', 'module' => 'Planering'],
        'inventory' => ['name' => 'Lager med lagerställen och EAN', 'status' => self::LIVE, 'readme' => 'Lagerställen i lager, zoner, hyllor och fack', 'module' => 'Lager'],
        'inventory_flow' => ['name' => 'Inleveranser, plocklistor och inventering', 'status' => self::LIVE, 'readme' => 'Inventering per hylla eller hela lagret', 'module' => 'Lager'],
        'inventory_purchase_orders' => ['name' => 'Inköpsorder och inköpsförslag', 'status' => self::LIVE, 'readme' => 'Inköpsorder till leverantörer', 'module' => 'Lager'],
        'inventory_scanner' => ['name' => 'Skanna lagret med mobilen, även utan nät', 'status' => self::LIVE, 'readme' => 'Skanna med mobilen: ta emot, plocka, flytta, inventera och slå upp varor', 'module' => 'Lager'],
        'inventory_valuation' => ['name' => 'Lagervärde vid bokslut', 'status' => self::LIVE, 'readme' => 'Lagervärde vid bokslut enligt FIFO eller vägt genomsnittspris', 'module' => 'Lager'],
        'inventory_images' => ['name' => 'Artikelbilder från mobilen och NONOX AI', 'status' => self::LIVE, 'readme' => 'Bilder på artiklarna, tagna direkt med mobilens kamera', 'module' => 'Lager'],
        'inventory_labels' => ['name' => 'Etiketter med streckkod och etikettstudio', 'status' => self::LIVE, 'readme' => 'Etiketter med pris, EAN-streckkod eller QR-kod', 'module' => 'Lager'],
        'inventory_batches' => ['name' => 'Batch och serienummer med spårning', 'status' => self::LIVE, 'readme' => 'Batch och serienummer: följ en artikel per batch med bäst före-datum', 'module' => 'Lager'],
        'inventory_transfers' => ['name' => 'Flyttorder mellan lager', 'status' => self::LIVE, 'readme' => 'Flyttorder mellan lager: varorna är på väg tills de tas emot', 'module' => 'Lager'],
        'inventory_mrp' => ['name' => 'Behovsplanering vecka för vecka', 'status' => self::LIVE, 'readme' => 'Behovsplanering: NONOX räknar vecka för vecka ut vad som behöver köpas in eller tillverkas', 'module' => 'Lager'],
        'work_orders' => ['name' => 'Arbetsorder med tid och material som blir fakturaunderlag', 'status' => self::LIVE, 'readme' => 'Arbetsorder för hantverkare: tid och material på plats', 'module' => 'Arbetsorder'],
        'work_orders_ata' => ['name' => 'ÄTA som kunden godkänner med pris innan arbetet görs', 'status' => self::LIVE, 'readme' => 'ÄTA som kunden signerar med namnteckning', 'module' => 'Arbetsorder'],
        'saas_metrics' => ['name' => 'Återkommande intäkter: MRR, ARR och churn ur avtalen', 'status' => self::LIVE, 'readme' => 'Återkommande intäkter ur avtalsfakturering och avtalsregistret', 'module' => 'NONOX SaaS'],
        'kitchen_recipes' => ['name' => 'Recept med portionskostnad och marginal per rätt', 'status' => self::LIVE, 'readme' => 'Recept med portionskostnad och marginal per rätt', 'module' => 'Kök'],
        'kitchen_waste' => ['name' => 'Svinn och personalmat, även från mobilen', 'status' => self::LIVE, 'readme' => 'Svinn med orsak, på sidan eller med mobilens Svinn-ruta', 'module' => 'Kök'],
        'kitchen_variance' => ['name' => 'Avvikelser mellan sålt och inventerat', 'status' => self::LIVE, 'readme' => 'Avvikelser mellan två inventeringar', 'module' => 'Kök'],
        'manufacturing_bom' => ['name' => 'Stycklistor med komponenter och arbetssteg', 'status' => self::LIVE, 'readme' => 'Stycklistor med komponenter i flera nivåer och arbetssteg', 'module' => 'Tillverkning'],
        'manufacturing_costing' => ['name' => 'Material, arbete och marginal direkt på offerten och ordern', 'status' => self::LIVE, 'readme' => 'Kalkyl på offerten och ordern', 'module' => 'Tillverkning'],
        'manufacturing_terminal' => ['name' => 'Verkstadsterminal: tid på tillverkningsorder från en surfplatta', 'status' => self::LIVE, 'readme' => 'Verkstadsterminal: surfplattor i verkstaden', 'module' => 'Tillverkning'],
        'manufacturing_postcalc' => ['name' => 'Efterkalkyl per produkt och arbetssteg', 'status' => self::LIVE, 'readme' => 'Efterkalkyl: kalkyl mot rapporterad tid per produkt och arbetssteg', 'module' => 'Tillverkning'],
        'manufacturing_orders' => ['name' => 'Tillverkningsorder som tar komponenter ur lagret och tar emot färdiga produkter', 'status' => self::LIVE, 'readme' => 'Tillverkningsorder', 'module' => 'Tillverkning'],
        'manufacturing_planning' => ['name' => 'Planeringskalender med leveransprognos och avvikelser', 'status' => self::LIVE, 'readme' => 'Planeringskalender för verkstaden', 'module' => 'Tillverkning'],
        'manufacturing_wall_screen' => ['name' => 'Storskärm i verkstaden med dagens arbete, förseningar och leveranser', 'status' => self::LIVE, 'readme' => 'Storskärm i verkstaden', 'module' => 'Tillverkning'],
        'signing_documents' => ['name' => 'Egna PDF-dokument för signering med namnteckning', 'status' => self::LIVE, 'readme' => 'Signering av egna PDF-dokument: flera undertecknare i vald ordning', 'module' => 'Signering'],
        'signing_fields' => ['name' => 'Fält i PDF:en per undertecknare: underskrift, datum och textfält', 'status' => self::LIVE, 'readme' => 'Fält placeras i PDF:en per undertecknare', 'module' => 'Signering'],
        'signing_templates' => ['name' => 'Signeringsmallar med roller och massutskick till många mottagare', 'status' => self::LIVE, 'readme' => 'Mallar med roller och massutskick', 'module' => 'Signering'],
        'crm' => ['name' => 'CRM med nyckeltal ur bokföringen', 'status' => self::LIVE, 'readme' => 'Kunder och prospekt med kontaktpersoner', 'module' => 'CRM'],
        'crm_activities' => ['name' => 'Aktiviteter med nästa steg', 'status' => self::LIVE, 'readme' => 'Aktiviteter med nästa steg', 'module' => 'CRM'],
        'crm_key_figures' => ['name' => 'Nyckeltal per kund ur bokföringen', 'status' => self::LIVE, 'readme' => 'Nyckeltal ur bokföringen per kund', 'module' => 'CRM'],
        'crm_pipeline' => ['name' => 'Säljtratt med affärer och obligatoriskt nästa steg', 'status' => self::LIVE, 'readme' => 'Affärer i en säljtratt', 'module' => 'CRM'],
        'crm_forecast' => ['name' => 'Prognos och mål per säljare', 'status' => self::LIVE, 'readme' => 'Prognos per månad', 'module' => 'CRM'],
        'crm_prospecting' => ['name' => 'Prospektering i företagsregistret med ringlistor', 'status' => self::LIVE, 'readme' => 'Prospektera i företagsregistret', 'module' => 'CRM'],
        'crm_calendar' => ['name' => 'CRM-aktiviteter i din egen kalender', 'status' => self::LIVE, 'readme' => 'Kalenderlänk för CRM', 'module' => 'CRM'],
        'crm_calendar_sync' => ['name' => 'Tvåvägssynk med Google Kalender och Outlook', 'status' => self::SOON, 'readme' => 'Tvåvägssynk med Google Kalender och Outlook', 'module' => 'CRM'],
        'crm_signing' => ['name' => 'Signering av offerter och avtal med namnteckning', 'status' => self::LIVE, 'readme' => 'Offerter och avtal signeras med namnteckning', 'module' => 'CRM'],
        'crm_quote_templates' => ['name' => 'Offertmallar med priser ur artikelregistret', 'status' => self::LIVE, 'readme' => 'Offertmallar med artiklar', 'module' => 'CRM'],
        'crm_agreements' => ['name' => 'Avtalsregister med påminnelse före uppsägning', 'status' => self::LIVE, 'readme' => 'Avtalsregister med påminnelse', 'module' => 'CRM'],
        'crm_email' => ['name' => 'Mejl loggas på rätt kund', 'status' => self::LIVE, 'readme' => 'Mejl loggas på rätt kund', 'module' => 'CRM'],
        'crm_mailings' => ['name' => 'Utskick till segment med klick per länk', 'status' => self::LIVE, 'readme' => 'Utskick till segment', 'module' => 'CRM'],
        'crm_forms' => ['name' => 'Webbformulär som skapar leads', 'status' => self::LIVE, 'readme' => 'Webbformulär som skapar leads', 'module' => 'CRM'],
        'control_visit' => ['name' => 'Kontrollbesök i personalliggaren', 'status' => self::LIVE, 'readme' => 'Kontrollbesöket ("Skatteverket är här") visar och exporterar liggaren', 'module' => 'Personalliggare'],
        'inbox' => ['name' => 'Inkorg för fakturor och kvitton', 'status' => self::LIVE, 'readme' => 'En egen e-postadress per företag för leverantörsfakturor, kvitton och dagsrapporter från kassasystem', 'module' => 'Inkorg'],
        'daily_reports' => ['name' => 'Dagsrapporter från kassasystemet', 'status' => self::LIVE, 'readme' => 'dagsrapporter läses utan AI, med mallar som en person godkänt', 'module' => 'Inkorg'],
        // Built (ADR-034) and dormant on the hosted service until the operator has an agreement with an open-banking provider; a self-hoster can switch it on with their own agreement.
        'bank_feed' => ['name' => 'Bankkoppling med BankID', 'status' => self::SOON, 'readme' => 'Bankkoppling med BankID genom öppen bankdata (PSD2)', 'module' => 'Bank'],
        'ai' => ['name' => 'NONOX AI läser underlag', 'status' => self::LIVE, 'readme' => 'Läser leverantörsfakturor, kvitton och utlägg direkt när de laddats upp eller fotograferats, och föreslår konton och belopp med företagets egen nyckel', 'module' => 'NONOX AI'],
        'consolidation' => ['name' => 'Koncernsammanställning med elimineringar, som internt underlag', 'status' => self::LIVE, 'readme' => 'Koncernsammanställning: ett internt underlag med elimineringar och koncernrapporter'],
        'multi_company' => ['name' => 'Flera företag per användare', 'status' => self::LIVE, 'readme' => 'Flera företag per användare med roller'],
        'roles' => ['name' => 'Roller för konsult, attestant och revisor', 'status' => self::LIVE, 'readme' => 'ägare, administratör, redovisningskonsult, bokförare, attestant och revisor'],
        'firm_overview' => ['name' => 'Mina företag', 'status' => self::LIVE, 'readme' => 'summor och en gemensam "Att göra" för alla klienter, med filter per konsult, deadline och typ'],
        'month_close' => ['name' => 'Månadsstängning per klient', 'status' => self::LIVE, 'readme' => '**Månadsstängning:** en rad per klient'],
        'tasks' => ['name' => 'Uppgifter mellan byrå och kund', 'status' => self::LIVE, 'readme' => 'delegera mellan byrån och kundens användare åt båda hållen'],
        'secure_chat' => ['name' => 'Krypterad chatt som raderas helt', 'status' => self::LIVE, 'readme' => 'Krypterad chatt som raderas helt'],
        'search' => ['name' => 'Sök med ⌘K', 'status' => self::LIVE, 'readme' => '**Sök med ⌘K:** en sökning över allt du har behörighet att se'],
        'overview' => ['name' => 'Översikt med att göra och prognos', 'status' => self::LIVE, 'readme' => 'Nyckeltal för företagaren'],
        'firm_branding' => ['name' => 'Byråns varumärke hos kunderna', 'status' => self::LIVE, 'readme' => 'Redovisningsbyråns varumärke: en byrå kan visa sin logga och sina färger för sina kunder'],
        'company_archive' => ['name' => 'Överlåtelse och arkivering av företag', 'status' => self::LIVE, 'readme' => 'ett företag kan arkiveras så att det bara kan läsas'],
        'installable_app' => ['name' => 'App på hemskärmen', 'status' => self::LIVE, 'readme' => 'NONOX installeras som app på hemskärmen'],
        'passkeys' => ['name' => 'Passkey för känsliga uppgifter', 'status' => self::LIVE, 'readme' => 'Passkey som andra steg vid inloggning'],
        'foreign_currency_purchases' => ['name' => 'Leverantörsfakturor i utländsk valuta', 'status' => self::LIVE, 'readme' => 'kursvinst eller kursförlust bokförs när fakturan betalas'],
        'foreign_currency_sales' => ['name' => 'Kundfakturor i utländsk valuta', 'status' => self::LIVE, 'readme' => 'Kundfakturor i utländsk valuta'],
        'sie' => ['name' => 'SIE4 in och ut', 'status' => self::LIVE, 'readme' => 'inläsning av SIE4 i två steg med avstämning'],
        'fortnox_import' => ['name' => 'Direkt flytt från Fortnox', 'status' => self::LIVE, 'readme' => 'direkt flytt från Fortnox via deras API'],
        'import_registers' => ['name' => 'Läs in register, obetalda fakturor och underlag från annat program', 'status' => self::LIVE, 'readme' => 'obetalda fakturor och underlag med en fil'],
        'archive' => ['name' => 'Arkivpaket per räkenskapsår', 'status' => self::LIVE, 'readme' => 'Arkivpaket per räkenskapsår'],
        'document_archive' => ['name' => 'Dokumentarkiv med lagringstid och bevarandespärr', 'status' => self::LIVE, 'readme' => 'Dokument: företagets avtal, försäkringar, tillstånd och policyer'],
        'business_guide' => ['name' => 'Företagsguiden med Min startplan', 'status' => self::LIVE, 'readme' => 'Företagsguiden: hur du startar och driver företaget'],
        'deadlines' => ['name' => 'Mina datum med kalenderlänk och påminnelser', 'status' => self::LIVE, 'readme' => 'Mina datum: företagets sista dagar för moms'],
        'vat_buffer' => ['name' => 'Momsbufferten: pengar som inte är dina', 'status' => self::LIVE, 'readme' => 'Momsbufferten: hur mycket av pengarna på banken'],
        'audit_log' => ['name' => 'Behandlingshistorik', 'status' => self::LIVE, 'readme' => 'Behandlingshistorik över allt som görs'],
        'branding' => ['name' => 'Egen logga och färger', 'status' => self::LIVE, 'readme' => 'Eget varumärke: logga och färger'],
        'payment_file_matching' => ['name' => 'Automatisk avstämning av betalfiler', 'status' => self::LIVE, 'readme' => 'Automatisk avstämning av betalfiler mot bankens svar'],
        'non_eu_goods_import' => ['name' => 'Import av varor från länder utanför EU', 'status' => self::LIVE, 'readme' => 'Import av varor från länder utanför EU: leverantörens faktura bokförs utan moms'],
        'ixbrl' => ['name' => 'Digital inlämning av årsredovisningen', 'status' => self::SOON, 'readme' => 'Digital inlämning av årsredovisningen till Bolagsverket (iXBRL)'],
        'public_api' => ['name' => 'Öppet API med webhooks', 'status' => self::LIVE, 'readme' => 'webhooks som signeras', 'module' => 'NONOX API'],
        'pos_integrations' => ['name' => 'Färdiga kopplingar från kassasystem', 'status' => self::SOON, 'readme' => 'Färdiga kopplingar från kassasystem'],
        // Built (ADR-050) and dormant until the operator has an agreement with a Peppol access-point provider.
        'peppol' => ['name' => 'E-faktura via Peppol genom Qvalia, från den 1 februari 2027', 'status' => self::SOON, 'readme' => 'E-faktura via Peppol genom Qvalia, från den 1 februari 2027', 'module' => 'Peppol e-faktura'],
        // Stage 1 built (ADR-054) and dormant until the operator's agreement with Skatteverket is signed.
        'skatteverket_api' => ['name' => 'Momsdeklaration, arbetsgivardeklaration, skattekonto och Skatteverkets meddelanden utan filer, från den 1 februari 2027 – du skriver under hos Skatteverket', 'status' => self::SOON, 'readme' => 'Momsdeklaration, arbetsgivardeklaration, skattekonto och Skatteverkets meddelanden utan filer, från den 1 februari 2027'],
        // ADR-070: live on nonox.app since the hash-chain key was set (2026-11-17); notice dates are advice until a lawyer has checked them.
        'share_register' => ['name' => 'Aktiebok och styrelserum för aktiebolag', 'status' => self::LIVE, 'readme' => 'Aktiebok och styrelserum för aktiebolag', 'module' => 'Aktiebok och styrelserum'],
        // Built (ADR-075) and blocked until a lawyer has answered how contact persons' data may be processed.
        'customer_portal' => ['name' => 'Kundportal där kunderna ser sina fakturor, kontoutdrag och offerter', 'status' => self::SOON, 'readme' => 'Kundportal där dina kunder loggar in med en kod i mejlet', 'module' => 'Kundportal'],
    ];

    /**
     * Words a public page may only use for a feature that is built. A page
     * that mentions one of these while the feature is coming fails a test.
     *
     * @var array<string, list<string>>
     */
    private const array SOON_PHRASES = [
        'payment_file_matching' => ['avstämning av betalfiler'],
        'ixbrl' => ['iXBRL', 'digital inlämning av årsredovisningen'],
        'pos_integrations' => ['direktkoppling', 'kopplas direkt'],
        'bank_feed' => ['bankkoppling', 'kopplas med bankid'],
        'skatteverket_api' => ['lämnas med bankid', 'direkt till skatteverket'],
    ];

    /** @return array<string, array{name: string, status: string, readme: string, module?: string}> */
    public static function all(): array
    {
        return self::FEATURES;
    }

    /** @return array{name: string, status: string, readme: string, module?: string} */
    public static function get(string $key): array
    {
        return self::FEATURES[$key] ?? throw new InvalidArgumentException("Unknown feature '{$key}'.");
    }

    public static function isLive(string $key): bool
    {
        return isset(self::FEATURES[$key]) && self::FEATURES[$key]['status'] === self::LIVE;
    }

    /** @return list<string> */
    public static function soonPhrases(): array
    {
        $phrases = [];

        foreach (self::SOON_PHRASES as $key => $words) {
            if (! self::isLive($key)) {
                array_push($phrases, ...$words);
            }
        }

        return $phrases;
    }
}
