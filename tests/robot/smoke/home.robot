*** Settings ***
Documentation    Smoke testy domovské stránky
Resource    ../resources/variables.robot
Resource    ../resources/keywords.robot
Library     RequestsLibrary

Suite Setup    Create API Session    api    ${BASE_URL}

*** Test Cases ***
Home returns 200
    ${resp}=    GET Should Return 200    /

Home contains Laravel text
    ${resp}=    GET Should Return 200    /
    Response Should Contain    ${resp}    Laravel
