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

/**
 * Allows the admin to get information about the AIS API.
 *
 * @package    aitool_gwdg
 * @copyright  2025 Universität Bayreuth
 * @author     Nikolai Jahreis
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use aitool_gwdg\form\management_form;
use aitool_gwdg\local\utils;
use core\output\html_writer;

require_once(__DIR__ . '/../../../../config.php');

require_admin();

$PAGE->set_context(context_system::instance());

// Execute the controller.
$PAGE->set_heading(get_string('subpluginspageheading', 'local_ai_manager'));
$PAGE->set_pagelayout('admin');
$PAGE->set_url('/local/ai_manager/tools/gwdg/management.php');

$managementform = new management_form(null);

if ($managementform->is_cancelled()) {
    redirect(new moodle_url('/admin/settings.php', ['section' => 'aitoolpluginsmanagement']));
} else if ($data = $managementform->get_data()) {
    $apiinfo = utils::get_api_info(
        $data->apikey,
        $data->baseurl
    );

    echo $OUTPUT->header();

    $managementform->display();

    echo html_writer::tag('hr', '', ['class' => 'mt-5 mb-5']);

    echo $OUTPUT->render_from_template(
        'aitool_gwdg/management',
        [
            'modelsjson' => json_encode(
                utils::format_models_info($apiinfo->models),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ),
        ]
    );

    echo $OUTPUT->footer();
} else {
    echo $OUTPUT->header();
    $managementform->display();
    echo $OUTPUT->footer();
}
