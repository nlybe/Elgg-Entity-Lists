# Change Log

## 7.10 (Dec 2026)

- Upgraded for Elgg 7.x compatibility (requires PHP 8.3); Elgg 6.x is no longer supported

## 6.9 (December 2026)

- Upgraded for Elgg 6.x compatibility (requires PHP 8.1 and datatables_api 6.x)
- Fixed: admin CSS is now extended on **admin.css**
- Fixed: group and object lists no longer fail when an owner or container cannot be loaded
- Security: the list data endpoints are now restricted to admins and to the types enabled in settings
- Fixed: users can be deleted from the user list
- Fixed: column sorting
- Fixed: the total number of records no longer changes when searching

## 5.8.1 (June 2023)

- Moved admin menu for entities list to topbar

## 5.8 (June 2023)

- Upgraded for Elgg 5.x compatibility

## 4.71 (June 2023)

- Replaced the deprecated function **get_registered_entity_types()** with **elgg_entity_types_with_capability()**

## 4.7 (June 2023)

- Moved css declaration to elgg-plugins.php

## 4.6 (Apr 2023)

- Deprecated code fix
- CSS improvements

## 4.5 (Apr 2023)

- Upgraded for Elgg 4.3.x compatibility
- Minor improvements

## 3.4 (Nov 2021)

- Upgraded to be compatible with Elgg 3.3.x
- Minor improvements and code cleanup

## 3.3 (Dec 2018)

- Upgraded to be compatible with Elgg 3.x

## 2.3.2 (Apr 2018)

- Added: option to show users and groups
- Updated: code improvements for using server-side options that DataTables provides through datatable-api plugin

## 2.3.1 (June 2017)

- Initial release
