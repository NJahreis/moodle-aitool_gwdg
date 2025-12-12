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
 * Settings for aitool_gwdg.
 *
 * @package    aitool_gwdg
 * @copyright  2025 Universitaet Bayreuth
 * @author     Nikolai Jahreis
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

global $CFG;

if ($hassiteconfig) {
    $settings->add(
        new admin_setting_configtext('aitool_gwdg/baseurl',
            new lang_string('baseurlsetting', 'aitool_gwdg'),
            new lang_string('baseurlsettingdesc', 'aitool_gwdg'),
            ''
        )
    );

    $settings->add(
        new admin_setting_configtext(
            'aitool_gwdg/globalapikey',
            new lang_string('globalapikeysetting', 'aitool_gwdg'),
            new lang_string('globalapikeysettingdesc', 'aitool_gwdg'),
            ''
        )
    );

    $settings->add(new admin_setting_configtextarea(
        'aitool_gwdg/availablemodels',
        new lang_string('availablemodelssetting', 'aitool_gwdg'),
        new lang_string('availablemodelssettingdesc', 'aitool_gwdg'),
        "openai-gpt-oss-120b\n"
        . "qwen2.5-omni-7b\n"
        . "qwen2.5-coder-32b-instruct\n"
        . "qwen3-coder-30b-a3b-instruct\n"
        . "qwen3-30b-a3b-thinking-2507\n"
        . "qwen3-30b-a3b-instruct-2507\n"
        . "qwen3-32b\n"
        . "qwen3-235b-a22b\n"
        . "qwen2.5-vl-72b-instruct#VISION\n"
        . "codestral-22b\n"
        . "mistral-large-instruct\n"
        . "gemma-3-27b-it\n"
        . "medgemma-27b-it\n"
        . "qwq-32b\n"
        . "deepseek-r1\n"
        . "deepseek-r1-distill-llama-70b\n"
        . "internvl2.5-8b#VISION\n"
        . "teuken-7b-instruct-research\n"
        . "meta-llama-3.1-8b-rag"
        . "meta-llama-3.1-8b-instruct\n"
        . "llama-3.1-sauerkrautlm-70b-instruct\n"
        . "llama-3.3-70b-instruct"
    ));

    $settings->add(
        new admin_setting_description(
            'aitool_gwdg/managementsitebutton',
            get_string('managementpage', 'aitool_gwdg'),
            '<p><a class="btn btn-secondary" href="' . $CFG->wwwroot . '/local/ai_manager/tools/gwdg/management.php">'
            . get_string('managementpagelink', 'aitool_gwdg')
            . '</a></p><p>'
            . get_string('managementpagelinkdesc', 'aitool_gwdg')
            . '</p>'
        )
    );
}
