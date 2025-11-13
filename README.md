# Sozialversicherungnummer-Validierungs-Tool
## Erste Schritte
1) Ich habe ein Laravel Projekt erstellt mit dem Befehl `composer create laravel/laravel "Name des Projekts"`.
2) Danach habe ich dem Projekt Livewire hinzugefügt mit dem Befehl `composer require livewire/livewire`.
3) Nachdem habe ich die Versionen von Livewire und Laravel mir angeschaut mit den Befehlen `composer info livewire/livewire` und `php artisan --version`, damit ich verifizieren kann, dass mein Projekt den Anforderungen entspricht.
4) Danach habe ich mir Tutorials für Laravel Livewire angeschaut.
5) Ich habe in einer Tutorial App einpaar Funktionen die Hilfreich wären ausprobiert.

## Anfang
1) Ich habe eine Livewire Component erstellt mit dem Befehl `php artisan make:livewire Name der Component`.
2) Ich habe danach bei dem File "welcome.blade.php" zwischen den `<body>` Tags diese Zeile geschrieben `<livewire: Name der Component/>`.
3) Ich habe meiner "welcome.blade.php" File ein Tailwindscript hinzugefügt.
4) Ich habe ein Fomular erstellt und habe dort 2 Input eingefügt.
5) Mit `wire:model.live` werden "Tool.php" und "tool.blade.php" miteinander verbunden und wenn eine "Rule" gebrochen wird, dann wird es "live" angezeigt.
6) Ich habe `@error` eingebaut und damit kann ich die Fehler anzeigen.
7) Ich habe einen Button hinzugefügt mit dem man dann später die Daten in die Datenbank einbauen kann.
8) Ich habe 2 Variablen erstellt "Birthday" und "Social_Security_Number".
9) Ich habe Regeln hinzugefügt, damit ich den Anforderungen der Arbeitstellung gerecht werde und habe eine Custom Message erstellt.




