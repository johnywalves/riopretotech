<?php
# This file was auto-generated. Adjust as needed.

# Protect against web entry
if ( !defined( 'MEDIAWIKI' ) ) {
	exit;
}

## Uncomment this to disable output buffering
# $wgDisableOutputCompression = true;

$wgSitename = getenv( 'MW_SITE_NAME' );
$wgMetaNamespace = str_replace( ' ', '_', getenv( 'MW_SITE_NAME' ) );

## The URL base path to the directory containing the wiki;
$wgScriptPath = "";
$wgServer = getenv( 'MW_SERVER' );
$wgResourceBasePath = $wgScriptPath;

## The URL path to static resources (images, scripts, etc.)
$wgLogo = "$wgResourceBasePath/resources/assets/wiki.png";

## UPO means: this is also a user preference option
$wgEnableEmail = true;
$wgEnableUserEmail = true; # UPO

$wgEmergencyContact = getenv( 'MW_EMERGENCY_CONTACT' );
$wgPasswordSender = getenv( 'MW_EMERGENCY_CONTACT' );

$wgEnotifUserTalk = false; # UPO
$wgEnotifWatchlist = false; # UPO
$wgEmailAuthentication = true;

## Database settings
$wgDBtype = "mysql";
$wgDBserver = getenv( 'MW_DB_SERVER' );
$wgDBname = getenv( 'MW_DB_NAME' );
$wgDBuser = getenv( 'MW_DB_USER' );
$wgDBpassword = getenv( 'MW_DB_PASSWORD' );

# MySQL specific settings
$wgDBprefix = getenv( 'MW_DB_PREFIX' );

# MySQL table options to use during installation or update
$wgDBTableOptions = "ENGINE=InnoDB, DEFAULT CHARSET=binary";

## Shared memory settings
$wgMainCacheType = CACHE_NONE;
$wgMemCachedServers = [];

## To enable image uploads, make sure the 'images' directory
## is writable, then set this to true:
$wgEnableUploads = true;
$wgUseImageMagick = true;
$wgImageMagickConvertCommand = "/usr/bin/convert";

# InstantCommons allows wiki to use images from https://commons.wikimedia.org
$wgUseInstantCommons = false;

# Periodically send a pingback to https://www.mediawiki.org/ with basic data
$wgPingback = false;

## If you use ImageMagick (or any other shell command) on a
## temporary directory, this must match that directory!
$wgTmpDirectory = false;

# Site language code, should be one of the list in ./languages/data/Names.php
$wgLanguageCode = getenv( 'MW_LANGUAGE_CODE' );

# Time zone
$wgLocaltimezone = getenv( 'MW_TIMEZONE' );

$wgSecretKey = getenv( 'MW_SECRET_KEY' );

# Changing this will log out all existing sessions.
$wgAuthenticationTokenVersion = "1";

# Site upgrade key. Must be set to a string (default provided) to turn off the
# temporary upgrade box that appears during upgrades. Set this to true to turn it off:
$wgUpgradeKey = getenv( 'MW_UPGRADE_KEY' );

## For attaching licensing metadata to pages, and displaying an
## appropriate copyright notice, you may include one of the following
## lines. These are not direct endorsements of the licenses; they're
## just definitions for the convenience of the user.
$wgRightsPage = ""; # Set to the title of a wiki page that describes your license/copyright
$wgRightsUrl = "";
$wgRightsText = "";
$wgRightsIcon = "";

# Path to the GNU diff3 utility. Used for conflict resolution.
$wgDiff3 = "/usr/bin/diff3";

## Default skin: you can change the default skin. Use the internal symbolic
## names, e.g. 'vector' or 'monobook':
$wgDefaultSkin = getenv( 'MW_DEFAULT_SKIN' );

# Enabled skins.
wfLoadSkin( 'MonoBook' );
wfLoadSkin( 'Timeless' );
wfLoadSkin( 'Vector' );
