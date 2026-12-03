<?php
/**
 * The about information of ezownerchange (ezinfo/about).
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 * @package ezownerchange
 */

class ezownerchangeInfo
{
    public static function info()
    {
        return array( 'Name' => "Exponential Owner Change",
                      'Version' => "1.4.8",
                      'Official status' => "Supported",
                      'Copyright' => "Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.",
                      'License' => "GNU General Public License v2.0 (or any later version)",
                      'Info_url' => "https://github.com/se7enxweb/ezownerchange",
                      'Includes' => array(
                          array( 'Name' => "Owner extension",
                                 'Copyright' => "Copyright (C) 2006 SCK-CEN, Kristof Coomans",
                                 'License' => "GNU General Public License v2.0 (or any later version)" ) ) );
    }
}
