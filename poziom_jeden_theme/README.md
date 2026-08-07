# Poziom Jeden Blog — motyw WordPress

Arcade'owa, pikselowa skórka bloga **Poziom Jeden**. Stworzona na bazie wyglądu strony
[PoziomJeden.pl](https://poziomjeden.pl) — niebieskie niebo, chmurki, grube czarne obramowania
i twarde cienie. Idealna dla bloga o gamedevie.

## Wymagania

- WordPress **6.0** lub nowszy
- PHP **7.4** lub nowszy

## Instalacja

### Sposób 1 — przez panel administracyjny (polecany)

1. Spakuj folder `poziom_jeden_theme` do archiwum ZIP (zip musi zawierać pliki motywu w głównym katalogu, a nie podkatalog).
   ```
   cd poziom_jeden_theme
   zip -r ../poziom-jeden-blog.zip .
   ```
2. W panelu WordPressa wejdź w **Wygląd → Motywy → Dodaj nowy → Wyślij motyw**.
3. Wybierz plik `poziom-jeden-blog.zip` i kliknij **Zainstaluj**.
4. Po instalacji kliknij **Aktywuj**.

### Sposób 2 — przez FTP / menedżer plików hostingu

1. Skopiuj folder `poziom_jeden_theme` (lub nazwij go np. `poziom-jeden-blog`) do katalogu `wp-content/themes/` na serwerze.
2. W panelu wejdź w **Wygląd → Motywy** i kliknij **Aktywuj** przy motywie „Poziom Jeden Blog".

### Sposób 3 — lokalnie (dev)

1. Umieść folder w `wp-content/themes/` swojej lokalnej instalacji WordPressa.
2. Aktywuj motyw w **Wygląd → Motywy**.

## Konfiguracja po aktywacji

1. **Strona główna bloga**
   - *Ustawienia → Czytanie* → „Twoja strona główna wyświetla" → zaznacz **Twoje ostatnie wpisy**.
   - Motyw wyświetli listę wpisów w siatce kart.

2. **Menu główne i menu stopki**
   - *Wygląd → Menu* → utwórz menu i przypisz do lokalizacji **„Menu główne"** oraz **„Menu stopki"**.

3. **Logo**
   - *Wygląd → Dostosuj → Identyfikacja witryny* → wgraj logo. Bez logo motyw pokazuje domyślną, pikselową ikonkę gamepada.

4. **Miniaturki wpisów**
   - Ustaw w każdym wpisie wyróżniony obraz (*Ustaw miniaturę*). Brak miniatury → wyświetlana jest automatyczna grafika z tytułem wpisu.

5. **Widżety w stopce**
   - *Wygląd → Widżety* → kolumna **„Stopka — kolumna 1"**. (Możesz dodać kolejne kolumny, duplikując rejestrację w `functions.php`.)

## Struktura plików

```
poziom_jeden_theme/
├── 404.php                 # strona błędu 404
├── archive.php             # archiwa (kategorie, tagi, daty, autor)
├── assets/js/main.js       # toggle menu mobilnego
├── footer.php              # stopka + widżety + menu stopki
├── front-page.php          # strona główna — siatka wpisów
├── functions.php           # konfiguracja, zasoby, helpery
├── header.php              # nagłówek, logo, menu, chmurki
├── index.php               # fallback listy wpisów
├── page.php                # podstrony
├── search.php              # wyniki wyszukiwania
├── searchform.php          # formularz wyszukiwania
├── single.php              # pojedynczy wpis + komentarze
├── style.css               # cały arkusz stylów + metadane motywu
└── template-parts/
    ├── content-card.php    # karta wpisu w gridzie
    └── content-single.php  # treść pojedynczego wpisu
```

## Dostosowanie kolorów

Wszystkie kolory marki są zdefiniowane jako zmienne CSS na początku `style.css`:

```css
:root {
    --m-red:    #FF0000;
    --m-yellow: #FFCC00;
    --m-blue:   #0070FF;
    --m-green:  #00A000;
    --m-sky:    #5C94FC;   /* tło strony */
    --ink:      #000000;
    --paper:    #ffffff;
}
```

Zmieniając wartość np. `--m-sky`, zmienisz kolor całego tła serwisu.

## FAQ

**Nie widzę motywu na liście?**
Upewnij się, że w ZIP-ie są pliki motywu w katalogu głównym (w szczególności `style.css`),
a nie w dodatkowym podfolderze. `style.css` musi znajdować się bezpośrednio w folderze motywu.

**Gdzie ustawić posty na stronie głównej?**
*Ustawienia → Czytanie* → zaznacz **Twoje ostatnie wpisy**.

## Licencja

GPL v2 lub nowsza — motyw opiera się na standardach motywów WordPress i może być dowolnie
modyfikowany oraz rozpowszechniany.
