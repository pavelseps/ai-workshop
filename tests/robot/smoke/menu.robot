*** Settings ***
Documentation    Test vytvoření jídelníčku na zítřek a ověření v kalendáři HP
Resource    ../resources/variables.robot
Resource    ../resources/keywords.robot
Library     RequestsLibrary
Library     Collections
Library     String
Library     DateTime

Suite Setup    Create API Session    api    ${BASE_URL}

*** Variables ***
${ADMIN_MENUS_CREATE}    /admin/menus/create
${ADMIN_MENUS_STORE}     /admin/menus
${HOME}                  /

*** Test Cases ***
Vytvořit jídelníček na zítřek a ověřit na HP
    ${resp}=    GET Should Return 200    ${ADMIN_MENUS_CREATE}

    # CSRF token (case-insensitive, libovolné uvozovky)
    ${csrf_matches}=    Get Regexp Matches    ${resp.text}    (?i)name=[\"\']_token[\"\'][^>]*value=[\"\']([^\"\']+)
    Should Not Be Empty    ${csrf_matches}    CSRF token nebyl nalezen na stránce create.
    ${csrf_token}=    Set Variable    ${csrf_matches[0]}

    # Canteens select block (robustní, case-insensitive, DOTALL)
    ${canteen_block}=    Get Regexp Matches    ${resp.text}    (?is)<select[^>]*id=[\"\']canteen_id[\"\'][^>]*>(.*?)</select>
    Should Not Be Empty    ${canteen_block}    Select canteen_id nebyl nalezen.
    ${canteen_options}=    Get Regexp Matches    ${canteen_block[0]}    (?i)<option[^>]*value=[\"\'](\d+)[\"\'][^>]*>\s*([^<]+?)\s*</option>
    Should Not Be Empty    ${canteen_options}    Nebyly nalezeny žádné jídelny v selectu.
    ${random_canteen}=    Evaluate    __import__('random').choice($canteen_options)
    ${canteen_id}=    Set Variable    ${random_canteen[1]}
    ${canteen_name}=    Set Variable    ${random_canteen[1]}

    # Meals select block
    ${meal_block}=    Get Regexp Matches    ${resp.text}    (?is)<select[^>]*id=[\"\']meal_id[\"\'][^>]*>(.*?)</select>
    Should Not Be Empty    ${meal_block}    Select meal_id nebyl nalezen.
    ${meal_options}=    Get Regexp Matches    ${meal_block[0]}    (?i)<option[^>]*value=[\"\'](\d+)[\"\'][^>]*>\s*([^<]+?)\s*</option>
    Should Not Be Empty    ${meal_options}    Nebyla nalezena žádná jídla v selectu.
    ${random_meal}=    Evaluate    __import__('random').choice($meal_options)
    ${meal_id}=    Set Variable    ${random_meal[0]}
    ${meal_name}=    Set Variable    ${random_meal[1]}

    ${tomorrow}=    Convert Time    now    result_format=%Y-%m-%d    increment=1 day
    ${tomorrow_month}=    Convert Time    ${tomorrow}    result_format=%Y-%m

    &{form}=    Create Dictionary    _token=${csrf_token}    canteen_id=${canteen_id}    meal_id=${meal_id}    date=${tomorrow}
    ${post}=    POST On Session    api    ${ADMIN_MENUS_STORE}    data=${form}    allow_redirects=${True}
    Should Be True    ${post.status_code} >= 200 and ${post.status_code} < 400    Odeslání formuláře selhalo: ${post.status_code}

    ${home}=    GET Should Return 200    ${HOME}?month=${tomorrow_month}
    Response Should Contain    ${home}    ${meal_name}
    Response Should Contain    ${home}    ${canteen_name}
