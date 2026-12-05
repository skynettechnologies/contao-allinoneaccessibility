# Changelog

[//]: <> (
Types of changes
    Added for new Addeds.
    Changed for changes in existing functionality.
    Deprecated for soon-to-be removed Addeds.
    Removed for now removed Addeds.
    Fixed for any bug fixes.
)

## [1.2.5](https://github.com/skynettechnologies/contao-allinoneaccessibility/tree/1.2.5) – 2026-12-04

- [Added] Expired paid plans are shown like the free plan, with "Paid plan expired" texts and "Renew Plan" buttons that open the dashboard
- [Added] Icon size presets show their size in px; "Set an exact size in pixels" starts from the selected preset
- [Changed] The "Dashboard" button opens the dashboard through a server redirect when clicked, instead of loading the sign-in link when the page opens
- [Changed] Icon sizes match the widget's own sizes: Big 75, Medium 65, Default 55, Small 45, Extra small 35 px
- [Changed] Exact widget position allows 0–500 px (was 0–250 px)
- [Changed] Accessibility Score: Alt Text Remediated comes from check-website, pages are counted out of all pages of the website, and the score is shown up to 99
- [Changed] New websites are registered with icon type 1 and the Medium icon size on desktop and mobile
- [Changed] "90+" features texts updated to "100+"
- [Changed] Backend CSS and JS load with a version stamp, so browsers pick up updates
- [Fixed] An exact position saved as 0 px keeps its side (left / right, top / bottom) after a reload
- [Fixed] PHP warning for the missing theme value on the backend settings page
- [Removed] Separate widget-settings call for the mobile position fields (widget-settings now returns them)

## [1.0.0](https://github.com/skynettechnologies/contao-allinoneaccessibility/tree/1.0.0.0) – 2023-08-29

- [Added] first release
