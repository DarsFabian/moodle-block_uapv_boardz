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
 * Boardz Form.
 *
 * @package    block_uapv_boardz
 * @copyright  2026 Fabian
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Form class for the UAPV Boardz block.
 * @package     block_uapv_boardz
 * @author      Fabian
 */
class block_uapv_boardz_edit_form extends block_edit_form {
    /**
     * Handles the display of the form for the creation of the block.
     * @return stdClass
     */
    #[Override]
    protected function specific_definition($mform) {
        $mform->addElement('text', 'teacher_url', get_string('teacher_url_input', 'block_uapv_boardz'));
        $mform->setDefault('teacher_url', 'https://boardz.univ-avignon.fr/teacher/course/');
        $mform->setType('teacher_url', PARAM_URL);

        $mform->addElement('text', 'student_url', get_string('student_url_input', 'block_uapv_boardz'));
        $mform->setDefault('student_url', 'https://boardz.univ-avignon.fr/student/course/');
        $mform->setType('student_url', PARAM_URL);
    }
}
