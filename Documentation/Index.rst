.. include:: Includes.txt

.. _start:

======================
Plugin Janolaw Service
======================

**Installation Instructions for TYPO3**

Verification of janolaw version
===============================

Please check that your legal texts are generated with **janolaw Version 3**. You
can verify this as follows:

1. Access your personal area `My janolaw <https://www.janolaw.de/login.html>`__
   and tap "Übersicht aufrufen" (overview).
2. Check whether the text in the overview was generated in 2016 or later.
3. Verify that the menu button "Stammdaten ändern" is available.

**If this is not the case**, please sign in to your personal account and
generate a new set of legal documents by answering the provided questions.

.. important::

   Please also pay attention to which service you have purchased. You may have
   purchased either the German or the multilingual version, containing only the
   imprint and the data protection policy (suitable for a
   `website <https://www.janolaw.de/internetrecht/firmen-webseiten/datenschutzerklaerung-impressum-abmahnschutz.html>`__),
   or a full set of documents including the GTCs, cancellation policy and the
   model withdrawal form (suitable for an
   `online shop <https://www.janolaw.de/internetrecht/internetshop/abmahnschutz-internetshop.html>`__).

Version history of the TYPO3 extension
======================================

.. list-table::
   :header-rows: 1
   :widths: 10 90

   * - Version
     - Changes
   * - 5.0
     - Support of TYPO3 13.4 LTS and TYPO3 14 (PHP 8.2+), after an update the
       database structure must be updated and the caches must be flushed!
   * - 4.0
     - Support of TYPO3 12 and TYPO3 13, after an update from 3.x the plugin
       elements must be created again (see update notes below), the database
       structure updated and the caches flushed!
   * - 3.0
     - Support of TYPO3 11 and TYPO3 12, after updates please flush the caches!
   * - 2.0
     - Support of TYPO3 10 and TYPO3 11, for updates please update the database
       structure!
   * - 1.2
     - Support of TYPO3 7, TYPO3 8 and TYPO3 9
   * - 1.0
     - Support of TYPO3 7 and TYPO3 8, multi-site function
   * - 0.1
     - Support of TYPO3 7

The screenshots and menu names in this manual refer to TYPO3 14. In TYPO3 13 you
find "Content → Layout" under "Web → Page" and the entries listed under "System"
in the Admin Tools.

1. Installation
===============

Please install the extension either via the extension manager ("Extensions") or,
if you use composer, with

.. code-block:: bash

   composer require janolaw/janolawservice

**Update from 4.x:** After the update, update the database structure
(System → Maintenance → "Analyze Database Structure") and flush all caches
("Flush cache").

**Update from 3.x:** Plugin elements created with version 3.x are not migrated
automatically and are no longer displayed after the update. Note down the
settings of each janolaw plugin element before updating. After the update,
update the database structure and flush all caches, add the plugin
"Show janolaw Service" to the affected pages again and delete the old elements.

2. Configuration
================

After installing the janolaw extension, configure the central settings under
System → Settings → "Extension Configuration" → "Configure extensions". Open the
entry **janolawservice**. Here you can enter the user ID and shop ID and adjust
the cache lifetime in hours ("Stunden fuers Cachen").

Enter the **user ID (customer number)** and **shop ID** you have received from
janolaw. You also find them in your personal area
`My janolaw <https://www.janolaw.de/login.html>`__ or in the e-mail you received
after creating the documents. Confirm your entries with
'Save "janolawservice" configuration'. The field "Informationen" shows whether
the janolaw service is reachable for your IDs.

.. image:: /Images/typo3-14-extension-configuration.png
   :alt: Extension configuration of janolawservice

If you do not have access to the central configuration, you can also enter the
user ID and shop ID when you create the content element.

3. Websites
===========

Open Content → Layout and add the legal texts from janolaw to your existing
pages in the page tree, or create new pages if necessary.

.. image:: /Images/typo3-14-page-tree.png
   :alt: Page tree with the pages for the legal texts

To integrate the texts automatically into the content of your website, select
the page, click "Create new content" and choose "Show janolaw Service" under
"Plugins".

.. image:: /Images/typo3-14-new-content.png
   :alt: New content dialog with the plugin Show janolaw Service

On the tab "Plugin" select the settings for this page. The field labels of the
plugin are in German:

.. list-table::
   :header-rows: 1
   :widths: 25 75

   * - Field
     - Meaning
   * - Sprache
     - Language of the document, if available: Deutsch (German), Englisch
       (English), Franzoesisch (French)
   * - Contenttyp
     - Document to display: AGB (terms and conditions), Impressum (imprint),
       Widerrufsbelehrung (cancellation policy), Datenschutzerklärung (privacy
       policy), Muster-Widerrufsformular (model withdrawal form)
   * - PDF Link
     - kein PDF (no PDF), PDF oben (PDF link above the text), PDF unten (PDF
       link below the text), nur PDF Link (PDF link only)
   * - Shop ID / User ID
     - Only needed if the ID for this page differs from the central setting

The PDF link is only available with janolaw Version 3 (see "Verification of
janolaw version").

Confirm your entries with "Save".

.. image:: /Images/typo3-14-plugin-settings.png
   :alt: Settings of the janolaw plugin

4. Integration via TypoScript
=============================

You can also integrate the texts into your template by using TypoScript.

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

Possible values for ``settings.janolawservice``:

*  ``language``: de, gb, fr
*  ``type``: terms, legaldetails, revocation, datasecurity,
   model-withdrawal-form
*  ``pdflink``: no_pdf (default), pdf_top, pdf_bottom, only_pdf_link
*  ``userid``: the user ID, if it differs from the central setting
*  ``shopid``: the shop ID, if it differs from the central setting

5. Multisite
============

If you use several websites with different janolaw shop and user IDs in one
TYPO3 installation, you can configure each of them via the content elements or
via TypoScript.

.. important::

   Any change to the janolaw documents must be made at www.janolaw.de. To do so,
   sign in to `My janolaw <https://www.janolaw.de/login.html>`__ and generate a
   new set of documents, if required.

Check
=====

Please check the integration of the legal texts on your website. If the
integration is correct, the documents you have created are synchronized via the
interface, saved there and automatically updated on your pages when they change.

If you operate an online shop
=============================

Then please consider the following points!

Making the order confirmation e-mail legally compliant
------------------------------------------------------

The following documents must be sent to the customer with the order confirmation
e-mail or at the latest with the delivery of the goods.

*  General Terms and Conditions
*  Revocation (return) policy
*  Model withdrawal form
*  Data protection policy (privacy policy)

To avoid a written warning notice, we strongly recommend to also send the data
protection policy with the order confirmation e-mail, because of Art. 12 of the
General Data Protection Regulation (GDPR), which is relevant for the data
protection policies of shops: https://dsgvo-gesetz.de/art-12-dsgvo/. The
regulation explicitly refers to the transfer to the data subject and not to the
general public. The following excerpt of Art. 12 (1) is in German:

.. image:: /Images/dsgvo-art-12.png
   :alt: Excerpt of Art. 12 (1) GDPR in German

.. important::

   Please make a test purchase to check that you have integrated the documents
   correctly in the order confirmation e-mail, and that the documents listed
   above have been integrated automatically via the interface.

If this only works partly, you have to add the remaining documents to the order
confirmation e-mail manually and also update them manually when they change.

*  You can send the documents as e-mail attachments by converting each legal
   text into a PDF file.
*  Alternatively, you may copy the legal text into the order confirmation e-mail
   below the purchase confirmation or signature. When using this method, make
   sure not to overwrite the legal texts inserted automatically via the
   interface, because your manual additions are overwritten during the next
   synchronization.

After logging in to your personal area
`My janolaw <https://www.janolaw.de/login.html>`__ you find your legal texts in
Word format via "Übersicht aufrufen".

.. note::

   Merely linking to the legal documents in the order confirmation e-mail is not
   sufficient!

Textual changes
---------------

Any change to the janolaw documents must be made at www.janolaw.de. To do so,
sign in to `My janolaw <https://www.janolaw.de/login.html>`__ and generate a new
set of documents, if required.

Model withdrawal form
---------------------

The model withdrawal form must be sent by e-mail or at the latest with the
delivery of the goods. It also has to be added as a further menu item or link in
your online shop, next to the links for terms and conditions, imprint, data
protection policy and cancellation policy.

Online dispute resolution (ODR platform)
----------------------------------------

The online dispute resolution platform of the EU was shut down on 20 July 2025
(`Regulation (EU) 2024/3228 <https://eur-lex.europa.eu/eli/reg/2024/3228/oj>`__).
A link to the ODR platform is no longer required. Please remove existing links
and references to it from your shop, your legal texts and your e-mail templates.

Troubleshooting
---------------

Please consider the following possible sources of error:

*  Check whether the service you purchased contains only the imprint and the
   data protection policy (suitable for websites), or all documents, i.e. also
   GTCs, cancellation policy and model withdrawal form (suitable for online
   shops).
*  Are the user ID (customer number) and the shop ID (legal texts ID) entered
   correctly (without spaces) and not mixed up?
*  The server must be able to open outgoing HTTPS connections to
   www.janolaw.de. PHP needs the cURL extension or the setting
   ``allow_url_fopen`` for this.
