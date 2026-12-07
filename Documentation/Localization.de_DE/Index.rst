.. _start:

======================
Plugin Janolaw Service
======================

**Einbindungsanleitung TYPO3**

Versionshinweis
===============

Bitte prüfen Sie ob Ihnen die Rechtstexte in der **janolaw Version 3** zur
Verfügung stehen. Dies ist der Fall, wenn die Texte im Jahr 2016 erstellt
worden sind. Sollten Sie Zweifel haben, dann prüfen Sie nach dem Login in Ihrem
persönlichen Bereich `My janolaw <https://www.janolaw.de/login.html>`__ in der
Übersicht das Datum der letzten Erstellung bzw. ob Sie den Menüpunkt
„Stammdaten ändern“ haben. Mit einer einmaligen Neubeantwortung des gesamten
Fragenkatalogs erhalten Sie automatisch die aktuelle Version.

.. important::

   Bitte achten Sie auch darauf, welchen Service Sie erworben haben, ob es sich
   hierbei um die deutsche bzw. mehrsprachige Version handelt und ob darin nur
   das Impressum und die Datenschutzerklärung
   (`Webseite <https://www.janolaw.de/internetrecht/firmen-webseiten/datenschutzerklaerung-impressum-abmahnschutz.html>`__)
   enthalten sind bzw. auch die AGB, Widerrufsbelehrung und das
   Muster-Widerrufsformular
   (`Internetshop <https://www.janolaw.de/internetrecht/internetshop/abmahnschutz-internetshop.html>`__).

Version Historie der TYPO3 Extension
====================================

.. list-table::
   :header-rows: 1
   :widths: 10 90

   * - Version
     - Änderungen
   * - 5.0
     - Support von TYPO3 13.4 LTS und TYPO3 14 (PHP 8.2+), nach einem Update
       muss die Datenbankstruktur aktualisiert und der Cache geleert werden!
   * - 4.0
     - Support von TYPO3 12 und TYPO3 13, nach einem Update von 3.x müssen die
       Plugin-Elemente neu angelegt werden (siehe Update unten), die
       Datenbankstruktur aktualisiert und die Caches gelöscht werden!
   * - 3.0
     - Support von TYPO3 11 und TYPO3 12, nach einem Update bitte die Caches
       aktualisieren!
   * - 2.0
     - Support von TYPO3 10 und TYPO3 11, für Updates bitte die
       Datenbankstruktur aktualisieren!
   * - 1.2
     - Support von TYPO3 7, TYPO3 8 und TYPO3 9
   * - 1.0
     - Support von TYPO3 7 und TYPO3 8, Multisitefunktion
   * - 0.1
     - Support von TYPO3 7

Die Abbildungen und Menünamen dieser Anleitung entsprechen TYPO3 14. In
TYPO3 13 finden Sie „Inhalt → Layout“ unter „Web → Seite“ und die Punkte unter
„System“ in den Verwaltungswerkzeugen.

1. Installation
===============

Installieren Sie die Extension entweder über die Erweiterungsverwaltung
(Extensions) oder falls Sie composer nutzen mit

.. code-block:: bash

   composer require janolaw/janolawservice

**Update von 4.x:** Aktualisieren Sie nach dem Update die Datenbankstruktur
(System → Wartung → „Analyze Database Structure“) und leeren Sie alle Caches
(„Flush cache“).

**Update von 3.x:** Plugin-Elemente, die mit Version 3.x angelegt wurden,
werden nicht automatisch übernommen und nach dem Update nicht mehr angezeigt.
Notieren Sie sich vor dem Update die Einstellungen jedes
janolaw-Plugin-Elements. Aktualisieren Sie nach dem Update die
Datenbankstruktur und leeren Sie alle Caches, legen Sie das Plugin
„Show janolaw Service“ auf den betroffenen Seiten neu an und löschen Sie die
alten Elemente.

2. Konfiguration
================

Nach der Installation der janolaw Extension nehmen Sie die zentralen
Einstellungen vor unter System → Einstellungen → „Extension Configuration“ →
„Configure extensions“. Öffnen Sie dort den Eintrag **janolawservice**. Hier
können Sie die User ID und Shop ID eintragen und die Cache Laufzeit in Stunden
anpassen.

Tragen Sie in die Maske Ihre **User-ID (Kundennummer)** und **Shop-ID** ein,
die Sie von janolaw erhalten haben. Sie finden diese in Ihrem persönlichen
Bereich `My janolaw <https://www.janolaw.de/login.html>`__ bzw. in der E-Mail,
die Sie nach der Erstellung der Dokumente erhalten haben. Bestätigen Sie die
Angaben mit „Save "janolawservice" configuration“. Unter „Informationen“ sehen
Sie, ob für Ihre Angaben der janolaw Service erreichbar ist.

.. image:: /Images/typo3-14-extension-configuration.png
   :alt: Extension Configuration von janolawservice

Falls Sie auf die zentrale Konfiguration keinen Zugriff haben, können Sie die
User ID und Shop ID auch beim Anlegen des Inhaltes pflegen.

3. Webseiten
============

Rufen Sie den Menüpunkt Inhalt → Layout auf und ergänzen im Seitenbaum die
bestehenden Seiten um die Rechtstexte von janolaw bzw. legen falls nötig neue
Seiten an.

.. image:: /Images/typo3-14-page-tree.png
   :alt: Seitenbaum mit den Seiten für die Rechtstexte

Um die Texte automatisiert in den Content der Webseiten einzubinden, wählen Sie
die jeweilige Seite aus, klicken auf „Neuen Inhalt erstellen“ und wählen unter
„Plugins“ den Eintrag „Show janolaw Service“.

.. image:: /Images/typo3-14-new-content.png
   :alt: Dialog für neuen Seiteninhalt mit dem Plugin Show janolaw Service

Im Reiter „Plugin“ ordnen Sie der Seite das gewünschte Dokument von janolaw zu
(Contenttyp) und wählen, falls vorhanden, die Sprachversion. Weicht für diese
Seite die Shop ID oder User ID von der zentralen Einstellung ab, tragen Sie
diese hier ein.

In der janolaw Version 3 (siehe Versionshinweis) können Sie über die Auswahl
„PDF Link“ die PDF-Version des Dokuments als Downloadlink oberhalb oder
unterhalb des Rechtstextes bzw. nur den Link anzeigen lassen.

Bestätigen Sie die Eingabe mit „Speichern“.

.. image:: /Images/typo3-14-plugin-settings.png
   :alt: Einstellungen des janolaw Plugins

4. Einbindung per TypoScript
============================

Alternativ können Sie Texte auch über TypoScript in Ihr Template integrieren.

.. code-block:: typoscript

   lib.pdflink = EXTBASEPLUGIN
   lib.pdflink {
       extensionName = Janolawservice
       pluginName = Showjanolawservice

       settings.janolawservice {
           language = de
           type = terms
           pdflink = only_pdf_link
           userid = 123
           shopid = 123
       }
   }

Mögliche Werte für ``settings.janolawservice``:

*  ``language``: de, gb, fr
*  ``type``: terms, legaldetails, revocation, datasecurity,
   model-withdrawal-form
*  ``pdflink``: no_pdf (Standard), pdf_top, pdf_bottom, only_pdf_link
*  ``userid``: die User ID, falls diese von der zentralen Einstellung abweicht
*  ``shopid``: die Shop ID, falls diese von der zentralen Einstellung abweicht

5. Multisite
============

Wenn Sie in einer TYPO3 Installation mehrere Seiten verwenden, die
unterschiedliche Shop- und User-IDs bei janolaw haben, so können Sie diese über
die Inhaltselemente oder über die TypoScript Konfiguration aussteuern.

.. important::

   Bitte nehmen Sie eventuelle Änderungen an den janolaw Dokumenten
   ausschließlich auf www.janolaw.de vor. Dazu müssen Sie sich in den Bereich
   `My janolaw <https://www.janolaw.de/login.html>`__ einloggen und dort die
   Dokumente ggf. neu erstellen.

Prüfung
=======

Bitte prüfen Sie die Einbindung der Rechtstexte auf den Webseiten. Wenn die
Einbindung korrekt erfolgt ist werden die von Ihnen erstellten Dokumente über
die Schnittstelle synchronisiert, dort gespeichert und automatisch bei
Änderungen auf den jeweiligen Seiten aktualisiert.

Wenn Sie einen Online-Shop betreiben
====================================

Dann berücksichtigen Sie bitte die folgenden Punkte!

E-Mail Auftragsbestätigung rechtssicher gestalten
-------------------------------------------------

Die folgenden Dokumente müssen per E-Mail Auftragsbestätigung oder spätestens
mit dem Warenversand dem Kunden zugeschickt werden.

*  AGB
*  Widerrufsbelehrung
*  Muster-Widerrufsformular
*  Datenschutzerklärung ab Mai 2018

Um eine Abmahnung zu vermeiden empfehlen wir auch den Versand der
Datenschutzerklärung in der E-Mail Auftragsbestätigung aufgrund des für die
Shop-Datenschutzerklärungen relevanten Art. 12 der Datenschutzgrundverordnung
(DSGVO) https://dsgvo-gesetz.de/art-12-dsgvo/. Hier wird explizit von der
Übermittlung an die betroffene Person gesprochen und nicht von der allgemeinen
Öffentlichkeit.

.. image:: /Images/dsgvo-art-12.png
   :alt: Auszug aus Art. 12 Abs. 1 DSGVO

.. important::

   Bitte prüfen Sie im Rahmen eines Testkaufs auch ob Sie die Dokumente in der
   E-Mail Auftragsbestätigung korrekt eingebunden haben bzw. ob die oben
   aufgeführten Dokumente per Schnittstelle automatisch eingebunden wurden.

Wenn die Funktionalität nur teilweise gegeben ist, dann müssen Sie die
restlichen Texte händisch in der E-Mail Auftragsbestätigung hinterlegen und
diese bei Änderungen manuell aktualisieren.

*  Der Versand kann dann als E-Mail Anhang erfolgen indem Sie die Rechtstexte
   jeweils als PDF Dokument umwandeln.
*  Alternativ können Sie den Rechtstext auch in die E-Mail Auftragsbestätigung
   unterhalb der Kaufbestätigung / Signatur herein kopieren. Bitte achten Sie
   bei dieser Variante darauf, dass Sie nicht die von der Schnittstelle
   automatisch eingespielten Rechtstexte überschreiben, da bei der nächsten
   Synchronisation die von Ihnen händisch ergänzten Texte überschrieben werden.

Ihre Rechtstexte im Word Format finden Sie nach dem Login in Ihrem
persönlichen Bereich `My janolaw <https://www.janolaw.de/login.html>`__ über
den Klick auf „Übersicht aufrufen“.

.. note::

   Eine reine Verlinkung auf die Rechtstexte in der E-Mail
   Auftragsbestätigung ist nicht ausreichend!

Textuelle Änderungen
--------------------

Bitte nehmen Sie eventuelle Änderungen an den janolaw Dokumenten
ausschließlich auf www.janolaw.de vor. Dazu müssen Sie sich in den Bereich
`My janolaw <https://www.janolaw.de/login.html>`__ einloggen und dort die
Dokumente ggf. neu erstellen.

Muster-Widerrufsformular
------------------------

Das Muster-Widerrufsformular muss per E-Mail oder spätestens mit dem
Warenversand zugeschickt werden. Zusätzlich muss das Widerrufsformular als
weiterer Menüpunkt / Link in Ihren Internetshop neben den schon bestehenden
Links für AGB, Impressum, Datenschutzerklärung und Widerrufsbelehrung angelegt
werden.

Online-Streitbeilegung (OS-Plattform)
-------------------------------------

Die Plattform der EU zur Online-Streitbeilegung wurde zum 20. Juli 2025
eingestellt
(`Verordnung (EU) 2024/3228 <https://eur-lex.europa.eu/eli/reg/2024/3228/oj>`__).
Ein Link auf die OS-Plattform ist nicht mehr erforderlich. Bitte entfernen Sie
vorhandene Links und Hinweise darauf aus Ihrem Shop, Ihren Rechtstexten und
E-Mail Vorlagen.

Probleme bei der Einbindung
---------------------------

Bitte prüfen Sie, ob Sie folgende Fehlerquellen ausschließen können:

*  Bitte achten Sie darauf, welchen Service Sie erworben haben, ob darin nur
   das Impressum und die Datenschutzerklärung (Webseiten) enthalten sind bzw.
   alle Dokumente d.h. auch AGB, Widerrufsbelehrung und
   Muster-Widerrufsformular (Online-Shops).
*  User-ID / Kundennummer bzw. SHOP-ID / Rechtstexte-ID korrekt eingetragen
   (ohne Leerzeichen) und nicht vertauscht?
*  Der Server muss ausgehende HTTPS-Verbindungen zu www.janolaw.de aufbauen
   können. PHP benötigt dafür die cURL-Erweiterung oder die Einstellung
   ``allow_url_fopen``.
