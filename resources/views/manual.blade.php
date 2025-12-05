@extends('layouts.app')

@section('title', 'Návod k používání a manuální testování')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-semibold mb-4">Návod k používání a manuální testování</h1>

        <p class="mb-6 text-[#4b4a47]">Tento návod vás krok za krokem provede vytvořením základních entit a jejich ověřením v aplikaci. Postupujte prosím v uvedeném pořadí. Ověřujte, že se po každém kroku zobrazují správné hlášky a záznamy jsou vidět v přehledech.</p>

        <div class="space-y-10">
            <section>
                <h2 class="text-xl font-semibold mb-3">1) Založení jídelny</h2>
                <ol class="list-decimal list-inside space-y-2">
                    <li>V horním menu klikněte na <strong>Jídelny</strong> nebo jděte na <code>/admin/canteens</code>.</li>
                    <li>Stiskněte tlačítko <strong>Vytvořit</strong>.</li>
                    <li>Vyplňte formulář (název, adresa, případně další pole) a klikněte na <strong>Uložit</strong>.</li>
                    <li>Ověřte, že se objeví hláška o úspěchu a nová jídelna je v seznamu. Vyzkoušejte <strong>Upravit</strong> a <strong>Smazat</strong>.</li>
                </ol>
            </section>

            <section>
                <h2 class="text-xl font-semibold mb-3">2) Založení alergenů</h2>
                <ol class="list-decimal list-inside space-y-2">
                    <li>V horním menu klikněte na <strong>Alergeny</strong> nebo jděte na <code>/admin/allergens</code>.</li>
                    <li>Klikněte na <strong>Vytvořit</strong>, vyplňte kód/název a uložte.</li>
                    <li>Vytvořte několik alergenů (např. <em>1 – Obiloviny, 3 – Vejce, 7 – Mléko</em>).</li>
                    <li>Ověřte, že se zobrazují v seznamu a lze je upravit/smazat.</li>
                </ol>
            </section>

            <section>
                <h2 class="text-xl font-semibold mb-3">3) Založení ingrediencí</h2>
                <ol class="list-decimal list-inside space-y-2">
                    <li>V horním menu klikněte na <strong>Ingredience</strong> nebo jděte na <code>/admin/ingredients</code>.</li>
                    <li>Klikněte na <strong>Vytvořit</strong>, zadejte název (např. <em>Kuřecí prso</em>, <em>Rýže</em>, <em>Smetana</em>) a uložte.</li>
                    <li>Ověřte, že funguje vyhledávání/autocomplete při přidávání ingrediencí do jídel (bude potřeba v kroku 4).</li>
                </ol>
            </section>

            <section>
                <h2 class="text-xl font-semibold mb-3">4) Založení jídel</h2>
                <ol class="list-decimal list-inside space-y-2">
                    <li>V horním menu klikněte na <strong>Jídla</strong> nebo jděte na <code>/admin/meals</code>.</li>
                    <li>Klikněte na <strong>Vytvořit</strong> a vyplňte základní údaje (název, popis, případně cenu).</li>
                    <li>Přidejte ingredience pomocí pole s vyhledáváním (zkontrolujte, že přidané ingredience se zobrazí ve výpisu).</li>
                    <li>Přiřaďte alergeny k jídlu (např. „Mléko“, „Vejce“), uložte a ověřte, že se alergeny zobrazují u jídla na detailu i v přehledu.</li>
                    <li>Vyzkoušejte <strong>Upravit</strong> a <strong>Smazat</strong> jídlo; ověřte hlášky a změny v přehledu.</li>
                </ol>
            </section>

            <section>
                <h2 class="text-xl font-semibold mb-3">5) Založení menu a přiřazení jídel</h2>
                <ol class="list-decimal list-inside space-y-2">
                    <li>V horním menu klikněte na <strong>Menu</strong> nebo jděte na <code>/admin/menus</code>.</li>
                    <li>Klikněte na <strong>Vytvořit</strong>, vyberte jídelnu, nastavte datum/období.</li>
                    <li>Přidejte do menu dříve vytvořená jídla (ověřte, že se správně zobrazují a ukládají).</li>
                    <li>Uložte a ověřte, že menu je viditelné na přehledu a zobrazuje přiřazená jídla.</li>
                </ol>
            </section>

            <section>
                <h2 class="text-xl font-semibold mb-3">6) Ověření na domovské stránce a v kalendáři</h2>
                <ol class="list-decimal list-inside space-y-2">
                    <li>Přejděte na <code>/</code> (Domů) nebo <strong>Dnešek</strong> na <code>/today</code>.</li>
                    <li>Ověřte, že pro aktuální den/období vidíte menu a jídla z vybrané jídelny.</li>
                    <li>Zkontrolujte, že se renderují alergeny a ingredience, pokud je aplikace zobrazuje u jídel.</li>
                </ol>
            </section>

            <section>
                <h2 class="text-xl font-semibold mb-3">7) Rychlý kontrolní checklist</h2>
                <ul class="list-disc list-inside space-y-1">
                    <li>Jídelna lze založit, upravit a smazat.</li>
                    <li>Alergeny lze založit a jsou vidět u jídel.</li>
                    <li>Ingredience lze založit a přidávat k jídlům přes vyhledávání.</li>
                    <li>Jídla lze založit, přiřadit alergeny a ingredience.</li>
                    <li>Menu lze založit pro jídelnu a přiřadit jídla.</li>
                    <li>Domovská stránka zobrazuje menu s jídly a případnými značkami alergenů.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-xl font-semibold mb-3">Poznámky k testování</h2>
                <ul class="list-disc list-inside space-y-1 text-[#4b4a47]">
                    <li>Po každé akci očekávejte informační hlášku (success/error) nahoře na stránce.</li>
                    <li>Pokud neuvidíte jídelnu/menu na přehledu, zkontrolujte filtr/období.</li>
                    <li>Vyzkoušejte přepínání jazyka <strong>CS/EN</strong> vpravo nahoře, stránka s návodem je v češtině.</li>
                </ul>
            </section>
        </div>
    </div>
@endsection


