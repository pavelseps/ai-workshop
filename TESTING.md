# MealVal - Testovací scénáře pro QA

Tento dokument obsahuje kompletní testovací scénáře pro manuální testování aplikace MealVal.

## 📋 Obsah

1. [Příprava testovacího prostředí](#příprava-testovacího-prostředí)
2. [Testování navigace a layoutu](#testování-navigace-a-layoutu)
3. [Testování modulu Jídelny](#testování-modulu-jídelny-canteens)
4. [Testování modulu Jídla](#testování-modulu-jídla-meals)
5. [Testování modulu Menu](#testování-modulu-menu)
6. [Testování modulu Alergeny](#testování-modulu-alergeny-allergens)
7. [Testování validací a chybových stavů](#testování-validací-a-chybových-stavů)
8. [Testování UI a responzivity](#testování-ui-a-responzivity)
9. [Testování výkonu](#testování-výkonu)
10. [Regresní testy](#regresní-testy)

---

## Příprava testovacího prostředí

### Prerekvizity
- [ ] Aplikace je spuštěna a dostupná na http://localhost:8000
- [ ] Databáze je naplněna testovacími daty (spuštěn `make seed`)
- [ ] Prohlížeč je připraven (doporučeno: Chrome/Firefox/Safari)
- [ ] DevTools jsou k dispozici pro kontrolu konzole

### Inicializace testovacího prostředí

```bash
# 1. Resetovat databázi a naplnit testovacími daty
make fresh

# 2. Spustit aplikaci
make dev

# 3. Otevřít v prohlížeči
open http://localhost:8000
```

### Testovací data po seedu

Po spuštění `make seed` byste měli mít:
- **3 jídelny**: Hlavní jídelna, Studentská menza, Fakultní bufet
- **10-15 jídel** s různými cenami a alergeny
- **14 alergenů**: Lepek, Korýši, Vejce, Ryby, atd.
- **Denní menu**: Na následujících 7 dní

---

## Testování navigace a layoutu

### Test 1.1: Úvodní stránka a přesměrování
**Cíl**: Ověřit, že úvodní stránka správně přesměruje na výpis menu

**Kroky**:
1. Otevřete http://localhost:8000
2. Ověřte, že jste přesměrováni na `/menus`
3. Ověřte, že se zobrazí výpis menu

**Očekávaný výsledek**:
- ✅ Automatické přesměrování funguje
- ✅ Zobrazí se stránka s výpisem menu
- ✅ Žádné chyby v konzoli

### Test 1.2: Navigační menu
**Cíl**: Ověřit funkčnost všech odkazů v navigaci

**Kroky**:
1. Zkontrolujte, že v navigační liště jsou následující odkazy:
   - Menu
   - Jídelny
   - Jídla
   - Alergeny
2. Klikněte postupně na každý odkaz
3. Ověřte, že se načte správná stránka

**Očekávaný výsledek**:
- ✅ Všechny odkazy fungují
- ✅ URL se mění správně
- ✅ Žádné 404 chyby
- ✅ Navigace má glass morphism efekt
- ✅ Logo se zobrazuje správně

### Test 1.3: Responzivní navigace
**Cíl**: Ověřit responzivitu navigace

**Kroky**:
1. Otevřete DevTools (F12)
2. Přepněte do mobilního zobrazení (375px width)
3. Zkontrolujte vzhled navigace
4. Zkuste desktop zobrazení (1920px width)

**Očekávaný výsledek**:
- ✅ Navigace se správně přizpůsobuje šířce obrazovky
- ✅ Text zůstává čitelný
- ✅ Odkazy jsou dostupné na všech rozlišeních

### Test 1.4: Vizuální design
**Cíl**: Ověřit správné zobrazení designu

**Kroky**:
1. Zkontrolujte gradient pozadí (purple to indigo)
2. Ověřte glass morphism efekty na kartách
3. Zkontrolujte hover efekty na tlačítkách
4. Ověřte, že font Inter je načten

**Očekávaný výsledek**:
- ✅ Gradient pozadí je viditelné
- ✅ Karty mají frosted glass efekt
- ✅ Hover efekty fungují plynule
- ✅ Text je dobře čitelný

---

## Testování modulu Jídelny (Canteens)

### Test 2.1: Výpis jídelen
**Cíl**: Ověřit správné zobrazení seznamu jídelen

**URL**: `/canteens`

**Kroky**:
1. Přejděte na stránku Jídelny
2. Zkontrolujte, že se zobrazí tabulka s jídelnami
3. Ověřte sloupce: Název, Lokace, Akce

**Očekávaný výsledek**:
- ✅ Zobrazují se všechny jídelny z databáze
- ✅ Každá jídelna má ikonu budovy
- ✅ Zobrazuje se název a lokace
- ✅ Tlačítka Zobrazit, Upravit, Smazat jsou viditelná
- ✅ Glass card design je aplikován

**Testovací data**:
- Minimálně 3 jídelny po seedu

### Test 2.2: Detail jídelny
**Cíl**: Ověřit zobrazení detailu jídelny

**Kroky**:
1. V seznamu jídelen klikněte na "Zobrazit" u první jídelny
2. Zkontrolujte zobrazené informace:
   - Název jídelny
   - Lokace
   - Popis (pokud existuje)
3. Ověřte tlačítka "Upravit" a "Zpět"

**Očekávaný výsledek**:
- ✅ Detail se zobrazí ve glass card stylu
- ✅ Všechny informace jsou správné
- ✅ Tlačítka fungují

### Test 2.3: Vytvoření nové jídelny
**Cíl**: Ověřit funkčnost vytváření jídelny

**Kroky**:
1. Na stránce `/canteens` klikněte na "Přidat jídelnu"
2. Vyplňte formulář:
   - **Název**: "Testovací jídelna QA"
   - **Lokace**: "Budova A, 3. patro"
   - **Popis**: "Toto je testovací jídelna pro QA účely"
3. Klikněte na "Vytvořit"

**Očekávaný výsledek**:
- ✅ Formulář má glass morphism design
- ✅ Po odeslání se zobrazí success zpráva
- ✅ Přesměrování na výpis jídelen
- ✅ Nová jídelna se zobrazí v seznamu
- ✅ Data jsou správně uložena

### Test 2.4: Úprava jídelny
**Cíl**: Ověřit funkčnost editace jídelny

**Kroky**:
1. V seznamu jídelen klikněte na "Upravit" u testovací jídelny
2. Změňte data:
   - **Název**: "Upravená testovací jídelna"
   - **Lokace**: "Budova B, 2. patro"
3. Klikněte na "Aktualizovat"

**Očekávaný výsledek**:
- ✅ Formulář je předvyplněn stávajícími daty
- ✅ Po odeslání se zobrazí success zpráva
- ✅ Data jsou správně aktualizována
- ✅ Změny jsou viditelné v seznamu

### Test 2.5: Smazání jídelny
**Cíl**: Ověřit funkčnost mazání jídelny

**Kroky**:
1. V seznamu jídelen klikněte na "Smazat" u testovací jídelny
2. Potvrďte smazání v dialogu

**Očekávaný výsledek**:
- ✅ Zobrazí se potvrzovací dialog
- ✅ Po potvrzení se jídelna smaže
- ✅ Zobrazí se success zpráva
- ✅ Jídelna zmizí ze seznamu

### Test 2.6: Validace formuláře jídelny
**Cíl**: Ověřit validaci povinných polí

**Kroky**:
1. Přejděte na vytvoření nové jídelny
2. Nechte pole prázdné a odešlete formulář
3. Vyplňte pouze název a odešlete
4. Vyplňte všechna pole a odešlete

**Očekávaný výsledek**:
- ✅ Prázdný formulář zobrazí chybové hlášky
- ✅ Chybí-li lokace, zobrazí se chyba
- ✅ Kompletní formulář se úspěšně odešle
- ✅ Chybové hlášky jsou červeně a s ikonu

---

## Testování modulu Jídla (Meals)

### Test 3.1: Výpis jídel
**Cíl**: Ověřit správné zobrazení seznamu jídel

**URL**: `/meals`

**Kroky**:
1. Přejděte na stránku Jídla
2. Zkontrolujte zobrazení tabulky
3. Ověřte sloupce: Název, Popis, Cena, Alergeny, Akce

**Očekávaný výsledek**:
- ✅ Zobrazují se všechna jídla
- ✅ Cena je formátována s měnou (Kč)
- ✅ Alergeny jsou zobrazeny jako badges
- ✅ Tlačítka akce fungují
- ✅ Řádky mají hover efekt

**Testovací data**:
- 10-15 jídel po seedu

### Test 3.2: Řazení a filtrování jídel
**Cíl**: Ověřit funkčnost řazení v tabulce

**Kroky**:
1. Na stránce `/meals` zkontrolujte hlavičky sloupců
2. Pokud je implementováno řazení, otestujte kliknutím na hlavičku
3. Ověřte změnu pořadí

**Očekávaný výsledek**:
- ✅ Řazení funguje správně (je-li implementováno)
- ✅ Data se přeuspořádají podle kliku

### Test 3.3: Detail jídla
**Cíl**: Ověřit zobrazení detailu jídla

**Kroky**:
1. Klikněte na "Zobrazit" u libovolného jídla
2. Zkontrolujte zobrazené sekce:
   - Název a popis
   - Cena s gradientem
   - Seznam alergenů (badges)
   - Seznam ingrediencí
   - Metadata (ID, datum vytvoření/úpravy)

**Očekávaný výsledek**:
- ✅ Detail je rozdělen do grid layoutu
- ✅ Všechny informace jsou zobrazeny
- ✅ Alergeny mají warning badges
- ✅ Ingredience jsou v seznamu
- ✅ Design je konzistentní s glass morphism

### Test 3.4: Vytvoření nového jídla - Základní
**Cíl**: Ověřit vytvoření jídla se základními údaji

**Kroky**:
1. Na stránce `/meals` klikněte "Přidat jídlo"
2. Vyplňte formulář:
   - **Název**: "QA Testovací jídlo"
   - **Popis**: "Popis testovacího jídla pro účely QA testování"
   - **Cena**: "150.50"
3. Nevybírejte žádné alergeny
4. Nepřidávejte ingredience
5. Klikněte "Vytvořit"

**Očekávaný výsledek**:
- ✅ Jídlo se vytvoří úspěšně
- ✅ Zobrazí se success zpráva
- ✅ Jídlo se objeví v seznamu
- ✅ Cena je správně formátována

### Test 3.5: Vytvoření jídla s alergeny
**Cíl**: Ověřit přiřazení alergenů k jídlu

**Kroky**:
1. Vytvořte nové jídlo
2. Vyplňte základní údaje:
   - **Název**: "Jídlo s alergeny"
   - **Cena**: "120"
3. Zaškrtněte několik alergenů (např. Lepek, Vejce, Mléko)
4. Odešlete formulář
5. Zobrazit detail jídla

**Očekávaný výsledek**:
- ✅ Checkboxy pro alergeny jsou správně stylované
- ✅ Vybrané alergeny se uloží
- ✅ V detailu se zobrazí všechny vybrané alergeny
- ✅ Alergeny mají warning badges

### Test 3.6: Vytvoření jídla s ingrediencemi
**Cíl**: Ověřit dynamické přidávání ingrediencí

**Kroky**:
1. Vytvořte nové jídlo "Jídlo s ingrediencemi"
2. Vyplňte základní údaje (název, cena)
3. V sekci Ingredience:
   - Přidejte ingredienci "Brambory"
   - Klikněte na "+ Přidat další ingredienci"
   - Přidejte "Cibule"
   - Klikněte na "+ Přidat další ingredienci"
   - Přidejte "Sůl"
4. Zkuste odstranit prostřední ingredienci (Cibule)
5. Odešlete formulář

**Očekávaný výsledek**:
- ✅ Tlačítko "+ Přidat ingredienci" funguje
- ✅ Objevují se nová pole pro ingredience
- ✅ Tlačítko "Odebrat" funguje
- ✅ Smazaná ingredience zmizí z formuláře
- ✅ Po uložení se zobrazí správné ingredience (Brambory, Sůl)

### Test 3.7: Úprava jídla
**Cíl**: Ověřit editaci existujícího jídla

**Kroky**:
1. Klikněte na "Upravit" u testovacího jídla
2. Změňte název na "Upravené QA jídlo"
3. Změňte cenu na "199.90"
4. Přidejte nový alergen
5. Odeberte existující alergen
6. Přidejte novou ingredienci
7. Odeberte existující ingredienci
8. Odešlete formulář

**Očekávaný výsledek**:
- ✅ Formulář je předvyplněn stávajícími daty
- ✅ Alergeny jsou zaškrtnuté podle uložených dat
- ✅ Ingredience jsou načtené
- ✅ Všechny změny se správně uloží
- ✅ V detailu jsou vidět aktualizované údaje

### Test 3.8: Smazání jídla
**Cíl**: Ověřit mazání jídla

**Kroky**:
1. Klikněte na "Smazat" u testovacího jídla
2. Potvrďte smazání

**Očekávaný výsledek**:
- ✅ Zobrazí se potvrzovací dialog
- ✅ Jídlo se smaže
- ✅ Zmizí ze seznamu
- ✅ Zobrazí se success zpráva

### Test 3.9: Validace formuláře jídla
**Cíl**: Komplexní test validace

**Testovací případy**:

#### 3.9.1: Prázdný formulář
- Odešlete prázdný formulář
- **Očekáváno**: Chyby u názvů a ceny

#### 3.9.2: Neplatná cena
- Zadejte cenu: "abc"
- **Očekáváno**: Chyba validace formátu ceny

#### 3.9.3: Záporná cena
- Zadejte cenu: "-50"
- **Očekáváno**: Chyba - cena musí být kladná

#### 3.9.4: Příliš dlouhý název
- Zadejte název s více než 255 znaky
- **Očekáváno**: Chyba - překročena maximální délka

#### 3.9.5: Prázdné ingredience
- Přidejte ingredienci, ale nechte pole prázdné
- **Očekáváno**: Buď se ignoruje, nebo zobrazí chyba

**Očekávaný výsledek celkově**:
- ✅ Všechny validace fungují správně
- ✅ Chybové zprávy jsou jasné a srozumitelné
- ✅ Červené ohraničení u chybových polí

---

## Testování modulu Menu

### Test 4.1: Výpis menu
**Cíl**: Ověřit zobrazení denního menu

**URL**: `/menus`

**Kroky**:
1. Přejděte na stránku Menu
2. Zkontrolujte zobrazení seznamu
3. Ověřte sloupce: Datum, Jídelna, Jídlo, Cena, Akce

**Očekávaný výsledek**:
- ✅ Zobrazují se všechna menu
- ✅ Datum má kalendářový badge
- ✅ Jídelna je zobrazena s lokací
- ✅ Cena má gradient style
- ✅ Tlačítka akcí fungují

**Testovací data**:
- Menu na následujících 7 dní po seedu

### Test 4.2: Filtrování menu podle data
**Cíl**: Ověřit, že menu jsou zobrazena v chronologickém pořadí

**Kroky**:
1. Zkontrolujte pořadí menu v seznamu
2. Ověřte, že nejstarší datum je první (nebo naopak podle implementace)

**Očekávaný výsledek**:
- ✅ Menu jsou seřazena podle data
- ✅ Formát data je konzistentní

### Test 4.3: Detail menu
**Cíl**: Ověřit zobrazení detailu menu

**Kroky**:
1. Klikněte na "Zobrazit" u libovolného menu
2. Zkontrolujte zobrazené informace:
   - Datum
   - Jídelna (s lokací)
   - Jídlo (s popisem)
   - Cena

**Očekávaný výsledek**:
- ✅ Všechny informace jsou kompletní
- ✅ Design je konzistentní

### Test 4.4: Vytvoření nového menu
**Cíl**: Ověřit vytvoření denního menu

**Kroky**:
1. Klikněte na "Přidat menu"
2. Vyplňte formulář:
   - **Jídelna**: Vyberte z dropdown
   - **Jídlo**: Vyberte z dropdown
   - **Datum**: Vyberte zítřejší datum
3. Odešlete formulář

**Očekávaný výsledek**:
- ✅ Dropdown selecty jsou funkční
- ✅ Date picker funguje správně
- ✅ Menu se vytvoří úspěšně
- ✅ Zobrazí se success zpráva
- ✅ Menu se objeví v seznamu

### Test 4.5: Úprava menu
**Cíl**: Ověřit editaci menu

**Kroky**:
1. Klikněte na "Upravit" u menu
2. Změňte jídlo na jiné
3. Změňte datum
4. Odešlete formulář

**Očekávaný výsledek**:
- ✅ Formulář je předvyplněn
- ✅ Změny se uloží správně
- ✅ Zobrazí se success zpráva

### Test 4.6: Smazání menu
**Cíl**: Ověřit mazání menu

**Kroky**:
1. Klikněte na "Smazat" u testovacího menu
2. Potvrďte smazání

**Očekávaný výsledek**:
- ✅ Zobrazí se potvrzovací dialog
- ✅ Menu se smaže
- ✅ Zmizí ze seznamu

### Test 4.7: Validace formuláře menu
**Cíl**: Ověřit validaci

**Testovací případy**:
- Odešlete bez výběru jídelny
- Odešlete bez výběru jídla
- Odešlete bez data
- Zkuste vytvořit duplicitní menu (stejná jídelna + jídlo + datum)

**Očekávaný výsledek**:
- ✅ Všechna povinná pole jsou validována
- ✅ Chybové zprávy se zobrazují

---

## Testování modulu Alergeny (Allergens)

### Test 5.1: Výpis alergenů
**Cíl**: Ověřit zobrazení seznamu alergenů

**URL**: `/allergens`

**Kroky**:
1. Přejděte na stránku Alergeny
2. Zkontrolujte tabulku
3. Ověřte sloupce: Kód, Název, Popis, Akce

**Očekávaný výsledek**:
- ✅ Zobrazuje se 14 alergenů (po seedu)
- ✅ Každý alergen má warning ikonu
- ✅ Kód je zobrazen jako badge
- ✅ Tlačítka akcí fungují

**Testovací data**:
```
1. Lepek (Gluten)
2. Korýši (Crustaceans)
3. Vejce (Eggs)
4. Ryby (Fish)
5. Burské oříšky (Peanuts)
... atd.
```

### Test 5.2: Detail alergenu
**Cíl**: Ověřit zobrazení detailu alergenu

**Kroky**:
1. Klikněte na "Zobrazit" u alergenu "Lepek"
2. Zkontrolujte zobrazené informace

**Očekávaný výsledek**:
- ✅ Zobrazí se název, kód a popis
- ✅ Design má warning theme

### Test 5.3: Vytvoření nového alergenu
**Cíl**: Ověřit vytvoření alergenu

**Kroky**:
1. Klikněte na "Přidat alergen"
2. Vyplňte:
   - **Název**: "QA Testovací alergen"
   - **Kód**: "QA1"
   - **Popis**: "Testovací alergen pro QA účely"
3. Odešlete formulář

**Očekávaný výsledek**:
- ✅ Alergen se vytvoří
- ✅ Zobrazí se v seznamu
- ✅ Success zpráva se zobrazí

### Test 5.4: Úprava alergenu
**Cíl**: Ověřit editaci alergenu

**Kroky**:
1. Upravte testovací alergen
2. Změňte název na "Upravený QA alergen"
3. Odešlete

**Očekávaný výsledek**:
- ✅ Formulář je předvyplněn
- ✅ Změny se uloží
- ✅ Aktualizace je viditelná v seznamu

### Test 5.5: Smazání alergenu
**Cíl**: Ověřit mazání alergenu

**Kroky**:
1. Smažte testovací alergen
2. Potvrďte smazání

**Očekávaný výsledek**:
- ✅ Alergen se smaže
- ✅ Zmizí ze seznamu

**⚠️ Poznámka**: Pokud je alergen přiřazen k jídlu, mělo by se zobrazit varování nebo zamezit smazání.

### Test 5.6: Validace formuláře alergenu
**Cíl**: Ověřit validaci

**Testovací případy**:
- Prázdný formulář
- Duplicitní kód
- Příliš dlouhý název

**Očekávaný výsledek**:
- ✅ Validace funguje správně
- ✅ Chybové zprávy jsou jasné

---

## Testování validací a chybových stavů

### Test 6.1: Flash messages
**Cíl**: Ověřit zobrazení flash zpráv

**Kroky**:
1. Vytvořte nový záznam (jídelna, jídlo, atd.)
2. Zkontrolujte success zprávu:
   - Zelené ohraničení
   - Checkmark ikona
   - Text zprávy
3. Zkuste vyvolat chybu (např. duplicitní záznam)
4. Zkontrolujte error zprávu:
   - Červené ohraničení
   - X ikona
   - Text chyby

**Očekávaný výsledek**:
- ✅ Success zprávy jsou zelené s checkmarkem
- ✅ Error zprávy jsou červené s X ikonou
- ✅ Zprávy mizí po zavření
- ✅ Animace fade-in funguje

### Test 6.2: Prázdné stavy (Empty States)
**Cíl**: Ověřit zobrazení prázdných seznamů

**Kroky**:
1. Resetujte databázi bez seedu: `php artisan migrate:fresh`
2. Navštivte každou sekci (meals, canteens, menus, allergens)
3. Zkontrolujte zobrazení prázdného stavu

**Očekávaný výsledek**:
- ✅ Zobrazí se zpráva "Žádné záznamy"
- ✅ Velká ikona je viditelná
- ✅ Tlačítko pro vytvoření nového záznamu je dostupné
- ✅ Design je konzistentní

### Test 6.3: 404 stránka
**Cíl**: Ověřit chybovou stránku

**Kroky**:
1. Navštivte neexistující URL: `/meals/99999`
2. Zkontrolujte chybovou stránku

**Očekávaný výsledek**:
- ✅ Zobrazí se 404 stránka (nebo Laravel error page)
- ✅ Chyba je jasná a srozumitelná

### Test 6.4: Validace duplicit
**Cíl**: Ověřit kontrolu duplicit

**Kroky**:
1. Zkuste vytvořit jídelnu se stejným názvem jako existující
2. Zkuste vytvořit alergen se stejným kódem

**Očekávaný výsledek**:
- ✅ Zobrazí se chybová zpráva
- ✅ Duplikát se nevytvoří

### Test 6.5: SQL Injection test (bezpečnost)
**Cíl**: Základní test proti SQL injection

**Kroky**:
1. V poli název jídla zadejte: `'; DROP TABLE meals; --`
2. Odešlete formulář

**Očekávaný výsledek**:
- ✅ Laravel parametrizované dotazy zabrání injection
- ✅ Text se uloží jako string
- ✅ Tabulka nebude smazána

### Test 6.6: XSS test (bezpečnost)
**Cíl**: Základní test proti XSS

**Kroky**:
1. V poli popis jídla zadejte: `<script>alert('XSS')</script>`
2. Odešlete formulář
3. Zobrazte detail jídla

**Očekávaný výsledek**:
- ✅ Script se neprovede
- ✅ Blade šablony automaticky escapují HTML
- ✅ Text je zobrazen jako čistý string

---

## Testování UI a responzivity

### Test 7.1: Responzivní design - Mobilní zařízení
**Cíl**: Ověřit funkcionalitu na mobilních zařízeních

**Rozlišení k testování**:
- iPhone SE (375px)
- iPhone 12 Pro (390px)
- Samsung Galaxy S20 (360px)

**Kroky**:
1. Otevřete DevTools a přepněte na mobilní zobrazení
2. Testujte každou stránku:
   - Navigace
   - Seznam záznamů
   - Formuláře
   - Detail záznamu

**Očekávaný výsledek**:
- ✅ Navigace je použitelná
- ✅ Tabulky se transformují do mobilního layoutu
- ✅ Formuláře jsou vyplnitelné
- ✅ Tlačítka jsou dostatečně velká
- ✅ Text je čitelný
- ✅ Žádné horizontální scrollování

### Test 7.2: Responzivní design - Tablet
**Cíl**: Ověřit funkcionalitu na tabletech

**Rozlišení k testování**:
- iPad Mini (768px)
- iPad Pro (1024px)

**Očekávaný výsledek**:
- ✅ Layout se správně přizpůsobuje
- ✅ Tabulky jsou čitelné
- ✅ Navigation je plně funkční

### Test 7.3: Responzivní design - Desktop
**Cíl**: Ověřit funkcionalitu na velkých obrazovkách

**Rozlišení k testování**:
- Full HD (1920px)
- 4K (3840px)

**Očekávaný výsledek**:
- ✅ Layout využívá dostupný prostor
- ✅ Obsah není příliš roztažený
- ✅ Čitelnost je zachována

### Test 7.4: Hover efekty
**Cíl**: Ověřit všechny hover stavy

**Prvky k testování**:
- Navigační odkazy
- Tlačítka (primární, secondary, danger)
- Řádky tabulek
- Karty
- Logo

**Očekávaný výsledek**:
- ✅ Hover efekt se zobrazí plynule
- ✅ Cursor se změní na pointer
- ✅ Scale transformace funguje (kde je implementována)
- ✅ Přechod je smooth (transition)

### Test 7.5: Animace
**Cíl**: Ověřit animace na stránkách

**Kroky**:
1. Načtěte různé stránky
2. Sledujte fade-in-up animaci
3. Zkontrolujte timing a plynulost

**Očekávaný výsledek**:
- ✅ Obsah se objevuje s fade-in-up efektem
- ✅ Animace není příliš rychlá ani pomalá
- ✅ Žádné trhání nebo glitche

### Test 7.6: Přístupnost (Accessibility)
**Cíl**: Základní test přístupnosti

**Kroky**:
1. Zkuste navigovat pomocí klávesnice (Tab)
2. Zkontrolujte kontrast textu (DevTools > Lighthouse)
3. Ověřte, že formulářové prvky mají labels
4. Zkontrolujte alt texty u obrázků

**Očekávaný výsledek**:
- ✅ Lze navigovat klávesnicí
- ✅ Focus stavy jsou viditelné
- ✅ Kontrast splňuje WCAG standardy
- ✅ Formuláře mají správné labels

### Test 7.7: Cross-browser testování
**Cíl**: Ověřit kompatibilitu napříč prohlížeči

**Prohlížeče k testování**:
- Chrome (nejnovější)
- Firefox (nejnovější)
- Safari (macOS)
- Edge (nejnovější)

**Očekávaný výsledek**:
- ✅ Aplikace funguje ve všech prohlížečích
- ✅ Glass morphism efekty jsou zobrazeny správně
- ✅ Žádné layout problémy
- ✅ JavaScript funguje bez chyb

---

## Testování výkonu

### Test 8.1: Rychlost načítání stránky
**Cíl**: Ověřit výkon aplikace

**Kroky**:
1. Otevřete DevTools > Network tab
2. Načtěte stránku s výpisem jídel
3. Zkontrolujte:
   - Load time
   - Počet requestů
   - Celková velikost přenesených dat

**Očekávaný výsledek**:
- ✅ Stránka se načte do 2 sekund
- ✅ Rozumný počet HTTP requestů
- ✅ Assety jsou optimalizované

### Test 8.2: Lighthouse audit
**Cíl**: Komplexní analýza výkonu

**Kroky**:
1. Otevřete DevTools > Lighthouse
2. Spusťte audit (Desktop)
3. Zkontrolujte skóre:
   - Performance
   - Accessibility
   - Best Practices
   - SEO

**Očekávaný výsledek**:
- ✅ Performance: 80+ bodů
- ✅ Accessibility: 90+ bodů
- ✅ Best Practices: 90+ bodů
- ✅ SEO: 80+ bodů

### Test 8.3: Databázový výkon
**Cíl**: Ověřit, že nedochází k N+1 problémům

**Kroky**:
1. Zapněte Laravel debugbar (pokud je dostupný)
2. Načtěte stránku s výpisem jídel s alergeny
3. Zkontrolujte počet SQL dotazů

**Očekávaný výsledek**:
- ✅ Použití eager loadingu (with())
- ✅ Minimální počet dotazů
- ✅ Žádné N+1 problémy

### Test 8.4: Console errors
**Cíl**: Ověřit absenci JavaScript chyb

**Kroky**:
1. Otevřete DevTools > Console
2. Procházejte různé stránky aplikace
3. Sledujte výskyt chyb nebo varování

**Očekávaný výsledek**:
- ✅ Žádné JavaScript chyby
- ✅ Žádná 404 na assety
- ✅ Žádná varování v konzoli

---

## Regresní testy

### Test 9.1: Kompletní workflow - Vytvoření menu
**Cíl**: End-to-end test celého procesu

**Scénář**: Vytvořit kompletní menu od základů

**Kroky**:
1. **Vytvořit novou jídelnu**
   - Název: "QA Testovací jídelna"
   - Lokace: "QA budova"
2. **Vytvořit nový alergen**
   - Název: "QA Alergen"
   - Kód: "QA"
3. **Vytvořit nové jídlo**
   - Název: "QA Testovací jídlo"
   - Cena: 99.50
   - Přiřadit QA alergen
   - Přidat 3 ingredience
4. **Vytvořit menu**
   - Vybrat QA jídelnu
   - Vybrat QA jídlo
   - Nastavit dnešní datum
5. **Ověřit výsledek**
   - Zkontrolovat detail menu
   - Ověřit, že všechny propojení fungují

**Očekávaný výsledek**:
- ✅ Všechny kroky proběhnou úspěšně
- ✅ Data jsou správně propojená
- ✅ Informace se zobrazují správně v detailu

### Test 9.2: Komplexní editace
**Cíl**: Test úpravy propojených entit

**Kroky**:
1. Upravte jídlo, které je v menu
2. Změňte cenu
3. Přidejte alergen
4. Zkontrolujte, že se změny projeví v menu

**Očekávaný výsledek**:
- ✅ Změny v jídle se projeví všude
- ✅ Menu zobrazuje aktuální data

### Test 9.3: Mazání propojených entit
**Cíl**: Ověřit chování při mazání

**Kroky**:
1. Zkuste smazat jídelnu, která má menu
2. Zkuste smazat jídlo, které je v menu
3. Zkuste smazat alergen přiřazený k jídlu

**Očekávaný výsledek**:
- ✅ Buď se zobrazí varování
- ✅ Nebo se kaskádově smažou závislé záznamy
- ✅ Nebo se mazání zablokuje

### Test 9.4: Hromadné operace
**Cíl**: Test vícenásobných operací

**Kroky**:
1. Vytvořte 10 jídel rychle za sebou
2. Vytvořte 10 menu rychle za sebou
3. Zkontrolujte konzistenci dat

**Očekávaný výsledek**:
- ✅ Všechny záznamy se vytvoří správně
- ✅ Žádné duplicity
- ✅ Data jsou konzistentní

---

## Checklist před release

### Funkční testy
- [ ] Všechny CRUD operace fungují pro všechny entity
- [ ] Validace formulářů funguje správně
- [ ] Flash zprávy se zobrazují
- [ ] Navigace funguje bez chyb
- [ ] Propojení mezi entitami funguje

### UI/UX testy
- [ ] Glass morphism design je aplikován všude
- [ ] Hover efekty fungují
- [ ] Animace jsou plynulé
- [ ] Responzivní design funguje na všech zařízeních
- [ ] Font Inter je načtený

### Výkonové testy
- [ ] Stránky se načítají rychle
- [ ] Žádné N+1 dotazy
- [ ] Assety jsou optimalizované
- [ ] Lighthouse skóre je přijatelné

### Bezpečnostní testy
- [ ] SQL Injection ochrana funguje
- [ ] XSS ochrana funguje
- [ ] CSRF tokeny jsou implementované
- [ ] Validace na server side funguje

### Cross-browser testy
- [ ] Chrome - OK
- [ ] Firefox - OK
- [ ] Safari - OK
- [ ] Edge - OK

### Dokumentace
- [ ] README.md je aktuální
- [ ] Testovací scénáře jsou kompletní
- [ ] API endpointy jsou zdokumentované (pokud existují)

---

## Nahlášení bugů

### Šablona pro bug report

```markdown
**Název**: [Stručný název bugu]

**Priorita**: Kritická / Vysoká / Střední / Nízká

**Prostředí**:
- URL: http://localhost:8000
- Prohlížeč: Chrome 118.0
- OS: macOS Sonoma
- Rozlišení: 1920x1080

**Kroky k reprodukci**:
1. Přejít na /meals
2. Kliknout na "Přidat jídlo"
3. ...

**Očekávané chování**:
Formulář by měl...

**Skutečné chování**:
Zobrazí se chyba...

**Screenshot**: [Přiložit screenshot]

**Console error**: [Kopie chyby z konzole]

**Dodatečné informace**:
- Vyskytuje se vždy / někdy
- Souvisí s...
```

---

## Kontakt a podpora

Pro otázky k testování kontaktujte:
- **QA Lead**: [jméno]
- **Developer**: [jméno]
- **Email**: [email]

---

*Dokument vytvořen: 30. října 2025*
*Verze: 1.0*
*Autor: QA Team*

