=== Wrenhollow Appointments ===
Contributors: tabatab
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.0.0
License: GPLv2 or later

An appointment request form as a block, with private storage, statuses and an email notification.

== Description ==

Add the block "Appointment request form" to any page. Requests appear under "Appointments" in the admin area and are never public.

This is a concept project for a fictional clinic. Do not use it for medical information.

== Notes ==

* One network address can send five requests per hour. Change this with the filter `wrenhollow_appointments_rate_limit`.
* Behind a proxy or CDN, the host has to pass the visitor's real address in REMOTE_ADDR.
* Data stays in the database when the plugin is deleted, unless you choose otherwise under Appointments > Settings.
