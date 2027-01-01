Security policy
===============

Thank you for helping to keep this plugin and the Moodle sites which use it safe. This document describes how to report a security issue in the plugin and how such a report is handled.


Security and Moodle release support
-----------------------------------

First of all: We take the security of this plugin very seriously.

Regular bugfixes are only backported to a limited extent, as it is described in the section "Moodle release support" in the README of the plugin.

Security fixes, however, are backported to the plugin versions for all Moodle releases which are still supported by Moodle HQ, including the releases which only receive security fixes there (see https://moodledev.io/general/releases).

Having said that, we would like to state that plugin versions for Moodle releases which are not supported by Moodle HQ anymore do not receive security fixes anymore as well. These versions remain available as-is.


Verify before reporting a vulnerability
---------------------------------------

Before you report an issue, please try in any case to reproduce it in the latest release of the plugin for the most recent Moodle release:

* If the issue exists there, please report it.
* If the issue does not exist there, but exists in the latest release of the plugin for an older Moodle release which is still supported, please report it as well and mention this fact in your report.
* If the issue exists in neither of them, it has already been fixed or it only affects plugin versions which are not supported anymore. In this case, please update the plugin instead of reporting the issue.


Reporting a vulnerability
-------------------------

Please do not report security issues in public GitHub issues, pull requests or forum posts.

Instead, please report them privately by using GitHub's private vulnerability reporting:

1. Open the "Security" tab of the affected plugin repository.
2. Click "Report a vulnerability".
3. Fill in the form and submit it.

Your report is only visible to you and to the maintainers of the plugin.

This is the preferred way to report a security issue. Only if you are not able to use this form, please send your report by email to security@moodle-an-hochschulen.de and name the affected plugin in the subject of your email.

If you are not sure whether a problem is a security issue, please report it privately anyway.

GitHub's form asks for quite a lot of details and may look complicated at first sight. Please do not let this put you off: Just fill it in to the best of your knowledge, we will sort out everything else together with you.

To help us understand and reproduce the issue, please include as much of the following as possible:

* The version of the plugin (see `version.php`) and the version of Moodle
* The PHP version and the database, if they are relevant for the issue
* A description of the vulnerability and its impact, i.e. what an attacker is able to do
* The affected page, web service, setting or file, if you know it
* The steps to reproduce the issue, ideally with a proof of concept
* The role or the capabilities which an attacker needs to exploit the issue
* A proposed fix, if you have one
* The name or the handle which you would like to be credited with, if you would like to be credited

Please remove all passwords, tokens, personal data and the addresses of production sites from your report.


What you can expect
-------------------

* We aim to give you a first response within two weeks. Please note that all of our plugins are maintained with limited resources.
* We will discuss the issue with you privately in the security advisory and will let you know if we accept the report. If we do not accept it, we will tell you why.
* If we accept the report, we will prepare a fix privately and will publish it as a new plugin release for each of the Moodle releases which are named above. If you would like to participate in crafting the fix, please let us know already when you report the issue.
* After the release, we will publish the security advisory and will credit you as the reporter, unless you prefer to remain anonymous.

Please keep the issue confidential until the fix has been released. If you would like to publish your findings yourself, please agree on the date with us beforehand.


Published security advisories
-----------------------------

The security advisories which have been published for the plugin are listed in the "Security" tab of the plugin repository in the section "Advisories".


CVE
---

We request a CVE as part of the publication of the security advisory if this is appropriate.

Please do not request a CVE for the issue yourself, neither before you report it to us nor together with your report. This only makes the handling of the issue more complicated.


Scope
-----

This policy covers the code of the plugin in the repository which you are reporting to.

The following things are out of scope:

* Vulnerabilities in Moodle core. Please report them to Moodle HQ as described on https://moodle.org/security/report.
* Vulnerabilities in other plugins. Please report them to the maintainers of these plugins.
* Vulnerabilities in third-party libraries which are bundled with the plugin, unless they are caused by the way the plugin uses the library. Please report them to the maintainers of the library. We are nevertheless happy to get a hint, so that we can update the library.
* Vulnerabilities which only exist in plugin versions for Moodle releases which are not supported by Moodle HQ anymore (see above).
* Actions which require site administrator permissions. Administrators are trusted users in Moodle by design.
* Behaviour which is documented as intended in the README of the plugin, especially in a section "Security considerations".
* The configuration of a server or of a Moodle site which is not considered best practice.
* Results of automated scanners without a description of how the finding can be reproduced or exploited.

Bugs which are not related to security are welcome as public GitHub issues. Please see the section "Bug and problem reports / Support requests" in the README of the plugin for details.


Bug bounty
----------

This plugin is an open source project which is maintained with limited resources. Therefore, we are not able to pay a bug bounty or any other financial reward for reported security issues.
