*** Settings ***
Library    RequestsLibrary

*** Keywords ***
Create API Session
    [Arguments]    ${alias}=api    ${base_url}=${BASE_URL}
    Create Session    ${alias}    ${base_url}

GET Should Return 200
    [Arguments]    ${path}=/    ${alias}=api
    ${resp}=    GET On Session    ${alias}    ${path}
    Should Be Equal As Integers    ${resp.status_code}    200
    RETURN    ${resp}

Response Should Contain
    [Arguments]    ${response}    ${text}
    Should Contain    ${response.text}    ${text}
