# Invoice Project

## Šta ovaj alat radi

Ovaj alat služi za obradu fiskalnih računa iz JSON fajla i pripremu podataka za unos u Google Sheets.

Alat:

* učitava JSON fajl sa računima
* pronalazi šifru proizvoda na osnovu naziva proizvoda
* generiše tabelu u formatu pogodnom za Google Sheets
* prikazuje proizvode koji nemaju dodeljenu šifru
* izračunava ukupan promet za ceo period
* izračunava ukupnu osnovicu
* izračunava ukupan PDV

---

# Kako koristiti alat

## Korak 1 - Priprema JSON fajla

Fajl sa računima potrebno je kopirati u folder:

```text
storage/sales/
```

Primer:

```text
storage/sales/sales.json
```

JSON fajl treba da sadrži fiskalne račune u formatu koji izvozi kasa.

---

## Korak 2 - Šifarnik proizvoda

Šifre proizvoda nalaze se u fajlu:

```text
storage/product-codes.json
```

Primer:

```json
{
    "BOTU CURE MASKA 1000": "3424",
    "KP BOTU CARE AMPULA": "3253"
}
```

Ako se pojavi novi proizvod, potrebno je dodati novu stavku u ovaj fajl.

---

## Korak 3 - Pokretanje aplikacije

Otvoriti Terminal u root folderu projekta.

Pokrenuti komandu:

```bash
php -S localhost:8000 -t public
```

Nakon uspešnog pokretanja pojaviće se poruka:

```text
PHP Development Server started
```

---

## Korak 4 - Otvaranje aplikacije

U internet browser-u otvoriti:

```text
http://localhost:8000
```

---

## Korak 5 - Kopiranje podataka

Na stranici će biti prikazane tabele.

Kliknuti na dugme:

```text
Copy for Google Sheets
```

ili ručno selektovati tabelu.

Zatim:

1. Otvoriti Google Sheets
2. Izabrati prvu ćeliju
3. Nalepiti podatke (Ctrl + V)

---

# Proizvodi bez šifre

Ako neki proizvod nema definisanu šifru u šifrarniku, na dnu stranice pojaviće se lista:

```text
Proizvodi bez šifre
```

Potrebno je pronaći odgovarajuću šifru i dodati je u:

```text
storage/product-codes.json
```

Nakon toga osvežiti stranicu.

---

# Napomena "Faktura"

Ako račun sadrži način plaćanja:

```text
Пренос на рачун
```

u koloni "Nap" automatski će biti upisano:

```text
Faktura
```

---

# Završni pregled

Na kraju svih računa prikazuje se:

* Ukupno promet
* Ukupno osnovica
* Ukupno PDV

Ove vrednosti predstavljaju zbir svih obrađenih računa iz učitanog JSON fajla.

---

# Struktura projekta

```text
invoice-project/
│
├── public/
│   └── index.php
│
├── src/
│   ├── Parsers/
│   └── Services/
│
├── storage/
│   ├── sales/
│   │   └── sales.json
│   │
│   └── product-codes.json
│
├── vendor/
│
├── composer.json
│
└── README.md
```
