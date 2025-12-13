# HLAVNÁ STRÁNKA LEKCIÍ - UX A UI POPIS

## 📋 Prehľad implementácie

Vytvoril som moderne, čisté a minimalistické používateľské rozhranie pre hlavnú stránku systému lekcií s úplným verejným prístupom (bez potreby prihlásenia pre študentov).

---

## 🎨 1. DIZAJNOVÝ KONCEPT

### Základné princípy:
- **Minimalizmus**: Veľa bieleho priestoru, žiadne zbytočné elementy
- **Vzdušnosť**: Dostatočné odstupy medzi prvkami (32-64px)
- **Čitateľnosť**: Jasná typografická hierarchia s fontom Inter
- **Modernosť**: Jemné tiene, zaoblené rohy, plynulé prechody
- **Responzivita**: Perfektne funguje na mobile, tablete aj desktope

### Farebná paleta:
- **Primárna farba**: `#3B82F6` (modrá) - pre akčné prvky
- **Pozadie**: `#FAFAFA` (svetlo šedá) - jemné pozadie stránky
- **Text**: `#111827` (tmavo šedá) - hlavné nadpisy
- **Sekundárny text**: `#6B7280` (stredne šedá) - popisy a metadata
- **Biele karty**: `#FFFFFF` - na obsah lekcií

---

## 🏗️ 2. ŠTRUKTÚRA ROZHRANIA

### A) HEADER (Horná lišta)

```
┌─────────────────────────────────────────────────────┐
│  📚 Študijný portál    [Všetky lekcie] [+ Vytvoriť] │
└─────────────────────────────────────────────────────┘
```

**Komponenty:**

1. **Logo s ikonou** (ľavá strana)
   - Ikona knihy (SVG, 32×32px)
   - Text "Študijný portál" (20px, tučný)
   - Kliknuteľné → naviguje na hlavnú stránku

2. **Navigácia** (pravá strana)
   - Link "Všetky lekcie" (aktívny = modrý s podčiarknutím)
   - Tlačidlo "Vytvoriť novú lekciu" (IBA pre učiteľov)
     - Modré pozadie (#3B82F6)
     - Biely text
     - Ikona "+" vľavo
     - Hover efekt: tmavšia + tieň

**Sticky positioning**: Header zostáva viditeľný pri scrollovaní

**DÔLEŽITÉ**: Žiadne tlačidlá "Login", "Prihlásiť sa" alebo "Registrácia"!

---

### B) HLAVNÁ STRÁNKA - Zoznam lekcií

#### Hlavička stránky:
```
        Všetky lekcie
  Prehľad dostupných vzdelávacích lekcií
```
- Centrované
- Veľký nadpis (48px)
- Podnadpis (18px, šedá)

#### Grid lekcií:
- **Responzívny grid**: 3 stĺpce na desktop, 1 na mobile
- **Medzery**: 32px medzi kartami
- **Automatické prispôsobenie**: minimálna šírka karty 360px

---

### C) KARTA LEKCIE

```
┌─────────────────────────────────────┐
│                                     │
│  Názov lekcie                       │
│  (22px, tučný)                      │
│                                     │
│  Toto je krátky popis lekcie, ktorý│
│  dáva študentom predstavu o obsahu. │
│  (15px, šedá)                       │
│                                     │
│  📅 12.11.2025                      │
│─────────────────────────────────────│
│  [  Otvoriť lekciu  →  ]           │
└─────────────────────────────────────┘
```

**Štruktúra karty:**

1. **Horná časť** (padding 32px)
   - **Názov lekcie**: Tmavo šedý, tučný, 22px
   - **Popis**: Krátky preview (150 znakov max), šedý text
   - **Dátum**: Ikona + formát "dd.mm.yyyy"

2. **Footer karty** (oddelený čiarou)
   - Tlačidlo "Otvoriť lekciu" → šípka
   - Modré (#3B82F6)
   - Zaberie celú šírku
   - Hover: tmavšia + zväčšenie

**Interakcie:**
- **Hover efekt na karte**: 
  - Zdvihne sa o 4px
  - Zobrazí sa jemný tieň
  - Zmena farby okraja
  - Plynulý prechod 0.3s

- **Kliknutie**: Naviguje na detail lekcie

**Animácie:**
- Karty sa postupne zjavia (fade in)
- Každá karta má mierne oneskorenie (stagger effect)

---

### D) PRÁZDNY STAV

Ak nie sú vytvorené žiadne lekcie:

```
        📚
        (veľká ikona knihy)
        
   Zatiaľ tu nie sú žiadne lekcie
   
   Lekcie sa objavia hneď, ako ich vytvorí učiteľ.
```

- Centrované vertikálne aj horizontálne
- Ikona 80×80px, šedá
- Jemný, priateľský text

---

### E) DETAIL LEKCIE

#### Navigácia späť:
```
← Späť na všetky lekcie
```
- Modrý link vľavo hore
- Hover: tmavšia modrá

#### Hlavička lekcie:
```
──────────────────────────────────────────
  Názov lekcie
  (42px, extra tučný)
  
  📅 Vytvorené: 12.11.2025  🔄 Aktualizované: 13.11.2025
──────────────────────────────────────────
```

#### Obsah lekcie:
- **Biela karta** s padding 48px
- **Markdown rendering**: Podpora pre:
  - Nadpisy (H1, H2, H3)
  - Tučný text, kurzíva
  - Zoznamy (bodkované, číslované)
  - Obrázky (zaoblené rohy)
  - Kód bloky (tmavé pozadie)
  - Matematické vzorce (KaTeX)
  - Citácie (modrý ľavý okraj)
  - Odkazy (modré, hover podčiarknutie)

**Typografia v obsahu:**
- Veľkosť textu: 17px
- Riadkovanie: 1.8 (výborná čitateľnosť)
- Maximálna šírka: 900px (optimálne pre čítanie)

---

## 📱 3. RESPONZIVITA

### Desktop (> 768px):
- Grid: 3 stĺpce
- Header: plná navigácia
- Obsah: široký layout

### Tablet (768px - 480px):
- Grid: 1 stĺpec
- Header: zmenšené medzery
- Admin tlačidlo: skryté "Vytvoriť", iba ikona

### Mobile (< 480px):
- Zmenšené padding (16px)
- Menšie nadpisy
- Stack layout pre všetko

---

## 🎭 4. INTERAKCIE A UX

### Ako študent používa systém:

1. **Vstup na stránku**
   - Študent otvorí hlavnú URL
   - Vidí všetky dostupné lekcie v prehľadnom gridu
   - Žiadne prihlásenie nie je potrebné

2. **Prezeranie lekcií**
   - Každá karta zobrazuje názov, popis a dátum
   - Hover efekt naznačuje, že karta je klikateľná
   - Jasné vizuálne oddelenie medzi lekciami

3. **Otvorenie lekcie**
   - Kliknutie na "Otvoriť lekciu"
   - Presmerovanie na detail
   - Zobrazí sa kompletný obsah

4. **Čítanie obsahu**
   - Pekne formátovaný markdown obsah
   - Podpora pre obrázky, kód, matematiku
   - "Späť" navigácia vždy dostupná

5. **Návrat na zoznam**
   - Kliknutie na "Späť na všetky lekcie"
   - Alebo logo v headeri

### Ako učiteľ používa systém:

1. **Prihlásený učiteľ**
   - V headeri vidí tlačidlo "Vytvoriť novú lekciu"
   - Prístup k admin sekcii

2. **Vytvorenie lekcie**
   - Kliknutie presmeruje na admin rozhranie
   - Využíva existujúci markdown editor

3. **Verejné zobrazenie**
   - Učiteľ môže vidieť lekcie tak, ako ich vidia študenti
   - Prepnutie medzi verejným a admin rozhraním

---

## 🔧 5. TECHNICKÉ DETAILY

### Vytvorené súbory:

1. **Controller**: `app/Http/Controllers/LessonsPublicController.php`
   - `index()` - zobrazí zoznam lekcií
   - `show($id)` - zobrazí detail lekcie

2. **Routes**: `routes/web.php`
   - `/` → zoznam lekcií
   - `/lekcie/{id}` → detail lekcie

3. **Layout**: `resources/views/layouts/public.blade.php`
   - Obsahuje header, navigation, footer
   - Sticky header s logom
   - Žiadne login komponenty

4. **Views**:
   - `resources/views/lessons/index.blade.php` - zoznam
   - `resources/views/lessons/show.blade.php` - detail

5. **CSS**: `public/css/public-lessons.css`
   - Kompletné štýly pre verejné rozhranie
   - Responzívny dizajn
   - Markdown styling
   - Animácie

### Použité knižnice:
- **Marked.js**: Konverzia markdown → HTML
- **KaTeX**: Rendering matematických vzorcov
- **Inter font**: Moderná typografia

---

## ✅ 6. SPLNENÉ POŽIADAVKY

✔ **Minimalistický dizajn** - Čisté, vzdušné rozhranie
✔ **Slovenčina** - Všetky texty v SK
✔ **Žiadne prihlásenie** - Študenti nemajú prístup k auth
✔ **Header s logom** - "Študijný portál" + ikona
✔ **Tlačidlo pre učiteľov** - "Vytvoriť novú lekciu"
✔ **Odkaz "Všetky lekcie"** - V navigácii
✔ **Karty lekcií** - Názov, popis, dátum, tlačidlo
✔ **Detail lekcie** - Kompletný markdown obsah
✔ **Responzivita** - Funguje na všetkých zariadeniach
✔ **Profesionálny dizajn** - Moderne, čisto, elegantne

---

## 🚀 7. SPUSTENIE

Systém je pripravený na použitie. Stačí:

1. Reštartovať Laravel server (ak beží)
2. Otvoriť hlavnú URL v prehliadači
3. Uvidíte novú verejnú stránku s lekciami

Admin rozhranie zostáva na: `/admin/lessons`

---

## 🎯 ZÁVER

Vytvoril som kompletné, moderné a minimalistické verejné rozhranie pre zobrazenie lekcií, ktoré:

- Je perfektne responzívne
- Nepotrebuje prihlásenie pre študentov
- Má jasné a intuitívne UI
- Podporuje všetky markdown features
- Vyzerá profesionálne a moderne
- Je v slovenčine

Dizajn sleduje najlepšie UX praktiky s dôrazom na čistotu, čitateľnosť a jednoduchosť.
