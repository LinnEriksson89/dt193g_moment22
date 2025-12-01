# dt193g_moment22
Laboration 2.2 i DT193G som går ut på att skapa en webbtjänst i ett ramverk och ansluta till valfri databasserver. Jag har valt att använda ramverket [Laravel](https://laravel.com/).

## Uppgiftens krav
Webbtjänsten ska skapa minst en databastabell med mins tre kolumner.

Måste innehålla datatyperna:
* Textsträng
* Integer/Decimaltal
* Boolean

Tabellen ska ha routes för:
* Hämta all data
* Hämta data med specifikt ID
* Lägga till data
* Uppdatera data för specifikt ID
* Radera specifikt ID

CRUD ska vara implementerat med följande verb:
* GET
* POST
* PUT
* DELETE

Webbtjänsten ska validera datan innan lagring och returnera tydliga felmeddelanden om data saknas. Data ska presenteras i JSON-format.