<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace aitool_gwdg\local;

use stdClass;

/**
 * Helper class for the GDWG API subplugin.
 *
 * @package    aitool_gwdg
 * @copyright  2025 Universitaet Bayreuth
 * @author     Nikolai Jahreis
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class utils {
    /**
     * Helper function to retrieve usage and model info data from the GDWG API.
     *
     * @param string $apikey the apikey to use
     * @param string $baseurl the base url for the API
     * @return stdClass
     */
    public static function get_api_info(string $apikey, string $baseurl): stdClass {
        $return = new stdClass();
        $apiconnector = \core\di::get(\aitool_gwdg\local\apihandler::class);
        $apiconnector->init($apikey, $baseurl);
        $return->models = $apiconnector->get_models_info();
        return $return;
    }

    /**
     * Format models endpoint data.
     *
     * @param string $modelsjson the models json string
     * @return array
     */
    public static function format_models_info(string $modelsjson) {
        $input = json_decode($modelsjson);
        $models = [];
        foreach ($input->data as $model) {
            $models[$model->name] = [
                'id' => $model->id,
                'input' => $model->input,
            ];
        }
        return $models;
    }
}
