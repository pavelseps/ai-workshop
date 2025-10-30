# Robot Framework testy

Tento adresář obsahuje jednoduché smoke testy pro ověření dostupnosti aplikace a UI test vytvoření jídelníčku.

## Požadavky
- Python 3.10+
- Doporučeno: pipx (nebo venv)

Instalace nástrojů (pipx):

```bash
pipx install robotframework
pipx install robotframework-requests
pipx install robotframework-seleniumlibrary
pipx install selenium
```

Alternativně přes pip ve virtuálním prostředí:

```bash
python -m venv .venv
source .venv/bin/activate
pip install robotframework robotframework-requests robotframework-seleniumlibrary selenium
```

Poznámka: Selenium 4 používá Selenium Manager, který umí automaticky stáhnout ovladače pro prohlížeč (Chrome/Edge/Firefox). Mějte nainstalovaný prohlížeč (např. Google Chrome).

## Spuštění API/Smoke testů
Základní URL lze přepsat proměnnou `BASE_URL` (výchozí je `http://localhost:8000`).

```bash
robot -d tests/robot/output -v BASE_URL:http://localhost:8000 tests/robot/smoke
```

## Spuštění UI testu
```bash
robot -d tests/robot/output -v BASE_URL:http://localhost:8000 tests/robot/ui
```

## Struktura
- `resources/variables.robot` – proměnné (např. BASE_URL)
- `resources/keywords.robot` – sdílená klíčová slova nad RequestsLibrary
- `smoke/home.robot` – smoke test domovské stránky
- `smoke/menu.robot` – API test vytvoření jídelníčku (alternativa k UI)
- `ui/menu_ui.robot` – UI test vytvoření jídelníčku přes prohlížeč
