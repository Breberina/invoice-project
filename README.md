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
# Supplier Invoice Import

## Overview

This tool is used for importing supplier fiscal receipts from the Serbian Tax Administration (SUF) and generating a monthly report that can be copied directly into Google Sheets.

---

# 1. Scan the Fiscal Receipt

For every supplier fiscal receipt you first need to obtain the **SUF URL**.

## Option 1 (Recommended)

1. Open the camera on your mobile phone.
2. Scan the QR code printed on the fiscal receipt.
3. Open the generated SUF link.
4. Save the URL (Draft e-mail, Notes, etc.).

Repeat this for every supplier receipt.

---

## Option 2 (If the QR code cannot be scanned)

Open:

https://suf.purs.gov.rs/verify/

Enter the receipt information:

- PFR Number
- PFR Date/Time
- Other required information

After the receipt is displayed:

1. Click **Print**.
2. Scan the QR code displayed on the printed preview.
3. Save the generated URL.

---

# 2. Import Receipts

Open:

```
supplier-import.php
```

For each saved URL:

1. Paste the SUF URL.
2. Click **Import**.
3. Wait until the receipt is successfully imported.

The application automatically stores every receipt in:

```
storage/supplier-invoices/YYYY-MM/
```

Example:

```
storage/supplier-invoices/2026-05/
```

Receipts are automatically grouped by the month of the fiscal receipt.

---

# 3. Generate Monthly Report

Open:

```
supplier-report.php
```

The report displays receipts for the current month by default.

If you need another month, specify it manually.

Example:

```
2026-05
```

After the report is generated:

- Click **Copy for Google Sheets**
- Paste the result into Google Sheets

---

# 4. Final Verification

Before submitting the monthly report, always verify:

- Number of imported receipts
- Number of items
- Total amount
- Total tax base
- Total VAT

The generated report **must match the supplier fiscal receipts for that month**.

---

# Current Version

Current version requires:

- Manual QR code scanning
- Manual URL collection
- Manual receipt import

Future versions will include:

- Automatic QR extraction from PDF files
- Automatic PDF import
- Improved product matching
- Additional validation and reporting features
---

# Uputstvo za korisnike (bez tehničkog znanja)

Ovo uputstvo je namenjeno korisnicima koji koriste alat za pripremu mesečnih izveštaja.

## 1. Prodaja

Na početku svakog meseca potrebno je preuzeti JSON fajl iz fiskalne kase.

Fajl preimenovati u format:

```text
sales-YYYY-MM.json
```

Primer:

```text
sales-2026-05.json
```

Zatim ga kopirati u folder:

```text
storage/sales/
```

Nakon toga otvoriti:

```text
http://localhost:8000
```

Ako je potrebno otvoriti drugi mesec:

```text
http://localhost:8000?month=2026-05
```

Kopirati tabelu u Google Sheets.

---

## 2. Dobavljački računi

Za svaki dobavljački fiskalni račun potrebno je sačuvati SUF link.

Ako QR kod može da se očita:

- skenirati QR kod telefonom
- otvoriti link
- sačuvati URL

Ako QR kod ne može da se očita:

Otvoriti:

https://suf.purs.gov.rs/verify/

Uneti podatke sa fiskalnog računa.

Nakon uspešne provere:

- otvoriti prikaz računa
- kliknuti **Štampa**
- skenirati QR kod koji se nalazi na stranici za štampu
- sačuvati URL

---

## 3. Import dobavljačkih računa

Otvoriti:

```text
http://localhost:8000/supplier-import.php
```

Za svaki sačuvani URL:

- nalepiti URL
- kliknuti **Import**

Računi će automatski biti sačuvani u odgovarajući mesečni folder.

Primer:

```text
storage/supplier-invoices/2026-05/
```

---

## 4. Generisanje izveštaja

Otvoriti:

```text
http://localhost:8000/supplier-report.php
```

Po podrazumevanim podešavanjima prikazuje se izveštaj za tekući mesec.

Ako želite drugi mesec:

```text
http://localhost:8000/supplier-report.php?month=2026-05
```

Kliknuti:

```text
Copy for Google Sheets
```

i nalepiti podatke u Google Sheets.

---

## 5. Obavezna završna kontrola

Pre nego što se izveštaj pošalje knjigovođi potrebno je proveriti:

- da su svi računi importovani
- da broj računa odgovara originalnim računima
- da ukupan promet odgovara zbiru svih računa
- da se osnovica slaže
- da se PDV slaže
- da nema proizvoda bez šifre

Tek nakon ove provere izveštaj je spreman za korišćenje.

---

# Plan za narednu verziju

Planirane funkcionalnosti:

- automatsko čitanje QR koda iz PDF računa
- automatski import PDF računa
- automatsko prepoznavanje proizvoda
- godišnji izveštaji
- napredna pretraga po mesecima
- dodatne kontrole ispravnosti podataka