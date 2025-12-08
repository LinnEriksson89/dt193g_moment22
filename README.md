# dt193g_moment22
Laboration 2.2 i DT193G som går ut på att skapa en webbtjänst i ett ramverk och ansluta till valfri databasserver. Jag har valt att använda ramverket [Laravel](https://laravel.com/).

## Rest-info
Endpoint för rest-tjänst är **/api/movie. För att köras lokalt används ```composer run dev``` och endpoint blir då http://localhost:8000/api/movie/

### GET
För get kan man hämta alla filmer med /api/movie eller en specifik film med /api/movie/{id} tex /api/movie/1

### POST
För att lägga till en film bifogas body enligt nedan med filmens titel, utgivningsår och om man har sett filmen eller inte.

```json
{
  "name" : "Exempel på titel",
  "year": "2025",
  "watched": false
}
```

### PUT
En film kan uppdateras genom att bifoga id i länken och body enligt nedan, expempelvis uppdateras filmen med id 1 på /api/movie/1

```json
{
  "name" : "Nytt exempel på titel",
  "year": "2024",
  "watched": true
}
```

### DELETE
Med verbet delete kan man radera en film. Det görs också genom att använda en länk med ett id tex /api/movie/1.

## Uppgiftens krav
Webbtjänsten ska skapa minst en databastabell med minst
tre kolumner.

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

Server startas med 
 composer run dev