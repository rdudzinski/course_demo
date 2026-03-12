# Kurs Symfony - System Zapisów na Szkolenia

Projekt to system demonstracyjny umożliwiający zapisywanie się na szkolenia. Implementuje architekturę warstwową (DDD/Hexagonal) z wykorzystaniem Symfony Messenger do integracji z systemami zewnętrznymi (CRM, Mailer).

## Dostępne Komendy i Opcje

### Rejestracja na szkolenie
Główna komenda do zapisu użytkownika na szkolenie.
```bash
bin/console app:training:register {trainingId} {userId} {email}
```
- `trainingId` (wymagane): ID szkolenia.
- `userId` (wymagane): ID użytkownika.
- `email` (wymagane): Adres e-mail użytkownika do potwierdzenia.

### Fixtures (dane testowe)
Ładuje przykładowe dane do bazy (klasa `AppFixtures`), tworząc:
- 10 szkoleń z datą w przeszłości (`Training past 1..10`),
- 5 szkoleń z datą w przyszłości (`Training future 1..5`).

Uruchomienie (domyślnie czyści dane przed załadowaniem fixture'ów):
```bash
bin/console doctrine:fixtures:load
```

Uruchomienie bez czyszczenia istniejących danych:
```bash
bin/console doctrine:fixtures:load --append
```

### Publikacja wiadomości z Outbox
Przesyła nieopublikowane wiadomości z tabeli outbox do magistrali wiadomości (Messenger).
```bash
bin/console app:training:outbox:publish --limit=100
```
- `--limit` (opcjonalne, domyślnie 100): Maksymalna liczba rekordów do przetworzenia w jednym uruchomieniu.

### Przetwarzanie asynchroniczne
Uruchomienie konsumenta dla wiadomości asynchronicznych (CRM, Mailer).
```bash
bin/console messenger:consume async
```

## Podział Odpowiedzialności (Warstwy i Klasy)

Projekt jest podzielony na moduły (np. `Training`), a wewnątrz nich na warstwy:

### 1. Warstwa Domeny (`src/Training/Domain`)
Centrum logiki biznesowej, niezależne od frameworków i bibliotek zewnętrznych.

### 2. Warstwa Aplikacji (`src/Training/Application`)
Orkiestracja procesów biznesowych.

### 3. Warstwa Infrastruktury (`src/Training/Infrastructure`)
Konkretne implementacje techniczne.

Wybrałem rozwiązanie DDD ze względu na łatwą skalowalność projektu i wydajność. DDD umożliwia rozdzielanie warstw i klas, co ułatwia testowanie i utrzymanie kodu. Dodatkowo warstwa domenowa jest niezależna od frameworków i bibliotek zewnętrznych, dzięki temu kod jest bardziej uniwersalny i łatwiejszy do przeniesienia na inne platformy.

Duplikaty wiadomości są wykrywane przez testy oparte o tabelę processed_message i klucz (consumer, message_id).
Każdy handler najpierw robi hasBeenProcessed() i jeśli wpis istnieje, kończy bez działania.

Komunikację pomiędzy modułami realizowałbym poprzez zdarzenia asynchroniczne. Synchroniczne zostawiłbym jedynie dla operacji wymagających natychmiastowej odpowiedzi. Pilnowałbym rozdzielenia odpowiedzialności aby moduły nie czytały sobie bezpośrednio z tabel tylko komunikowały się pomiędzy sobą.

## Logowanie
System loguje kluczowe zdarzenia (początek/koniec zapisu, duplikaty, brak miejsc, sukcesy/porażki integracji) przy użyciu `Psr\Log\LoggerInterface`. Logi są przydatne do monitorowania zdarzeń asynchronicznych i wykrywania błędów w komunikacji z CRM i Mailerem.
