# Sorting Service Refactoring

## Overview
Refactored the Hungarian `RendezesService` to English `SortingService` for better code maintainability and international collaboration.

## What Was Changed

### 1. Service Class
- **Old**: `RendezesService` (Hungarian for "Sorting Service")
- **New**: `SortingService`

### 2. Method Names
| Old (Hungarian) | New (English) |
|----------------|---------------|
| `getRendezesiParameterek()` | `getSortingParameters()` |
| `rendezesAlkalmazasa()` | `applySorting()` |
| `rendezesAlkalmazasaModellSzabalyokkal()` | `applySortingWithModelRules()` |
| `rendezesiMezoLetezikE()` | `sortFieldExists()` |
| `getRendezesiParameterekMintSzoveg()` | `getSortingParametersAsText()` |
| `getRendezesiParameterekNezethez()` | `getSortingParametersForView()` |
| `getRendezesiParameterekKeresbol()` | `getSortingParametersFromRequest()` |

### 3. Parameter Names
| Old (Hungarian) | New (English) |
|----------------|---------------|
| `rendezes_szerint` | `sort_by` |
| `rendezes_sorrend` | `sort_direction` |
| `novekvo` | `asc` |
| `csokkeno` | `desc` |
| `rendezesszerint` | `sortBy` |
| `rendezesSorrend` | `sortDirection` |
| `szurok` | `filters` |

### 4. Files Updated

#### Controllers
- `app/Http/Controllers/MenuController.php`
- `app/Http/Controllers/CanteenController.php`
- `app/Http/Controllers/MealController.php`

#### Views
- `resources/views/menus/index.blade.php`
- `resources/views/canteens/index.blade.php`
- `resources/views/meals/index.blade.php`

#### Services
- Deleted: `app/Services/RendezesService.php`
- Created: `app/Services/SortingService.php`

#### Documentation
- `REFACTORING_SUMMARY.md` (updated variable names)

## Benefits

1. **Better Internationalization**: Code is now in English, making it accessible to developers worldwide
2. **Improved Maintainability**: Standard English naming conventions make the code easier to understand
3. **Consistency**: Aligns with the existing `FilterService` which was already in English
4. **URL Parameters**: Query strings now use standard English conventions (`sort_by=name&sort_direction=asc`)

## Usage Example

### Before (Hungarian)
```php
$rendezesiParameterek = $this->rendezesService->getRendezesiParameterek(
    $request,
    ['name', 'created_at'],
    'name',
    'novekvo'
);

$query = $this->rendezesService->rendezesAlkalmazasa(
    $query, 
    $rendezesiParameterek['rendezes_szerint'], 
    $rendezesiParameterek['rendezes_sorrend']
);

return view('index', [
    'rendezesszerint' => $rendezesiParameterek['rendezes_szerint'],
    'rendezesSorrend' => $rendezesiParameterek['rendezes_sorrend'],
]);
```

### After (English)
```php
$sortingParameters = $this->sortingService->getSortingParameters(
    $request,
    ['name', 'created_at'],
    'name',
    'asc'
);

$query = $this->sortingService->applySorting(
    $query, 
    $sortingParameters['sort_by'], 
    $sortingParameters['sort_direction']
);

return view('index', [
    'sortBy' => $sortingParameters['sort_by'],
    'sortDirection' => $sortingParameters['sort_direction'],
]);
```

## View Example

### Before (Hungarian)
```blade
<a href="{{ route('meals.index', ['rendezes_szerint' => 'name', 'rendezes_sorrend' => $rendezesszerint === 'name' && $rendezesSorrend === 'novekvo' ? 'csokkeno' : 'novekvo']) }}">
    Název
    @if($rendezesszerint === 'name')
        @if($rendezesSorrend === 'novekvo')
            ↑
        @else
            ↓
        @endif
    @endif
</a>
```

### After (English)
```blade
<a href="{{ route('meals.index', ['sort_by' => 'name', 'sort_direction' => $sortBy === 'name' && $sortDirection === 'asc' ? 'desc' : 'asc']) }}">
    Název
    @if($sortBy === 'name')
        @if($sortDirection === 'asc')
            ↑
        @else
            ↓
        @endif
    @endif
</a>
```

## Testing

All existing functionality has been preserved. The refactoring:
- ✅ Maintains the same sorting logic
- ✅ Preserves all method signatures (just renamed)
- ✅ Updates all references across controllers and views
- ✅ No breaking changes to functionality
- ✅ URL parameters changed from Hungarian to English

## Notes

The service includes an anti-pattern method `applySortingWithModelRules()` that has hard-coded logic for specific models (Canteen, Meal, Menu). This is intentionally preserved from the original code but marked as an anti-pattern for future refactoring consideration.

