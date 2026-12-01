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

namespace report_coursemanager\local\backup;

use moodle_url;

/**
 * Course backup with one archive per section, chosen by the user in the exports tab.
 *
 * - first archive : section 0, common content, question bank (and, in Moodle 5.x, the sections of the question
 *   bank activities), named "section0_<Moodle file name>" ;
 * - then one archive per other section with at least one activity, named "section<number>_<Moodle file name>".
 * Empty sections (no activity) have no archive.
 * Restore : first archive in a new course, then other archives in this course with "Merge the backup into this course".
 *
 * If an archive reaches the size threshold, no backup is created : the user is told that the automatic backup
 * is not possible because of its size, and must make the backup themselves.
 *
 * @package    report_coursemanager
 * @copyright  2022 Olivier VALENTIN
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class section_strategy extends split_strategy {
    /**
     * Short name of the strategy, used in logs.
     *
     * @return string
     */
    public function get_name(): string {
        return 'section';
    }

    /**
     * One part per section with activities, section 0 and question bank in the first one.
     *
     * @param launch_result $result Result, to add error steps.
     * @param int $courseid Course ID.
     * @return array|null Parts : list of objects (number, name, size, questionbank, sections), or null on error.
     */
    protected function plan_parts(launch_result $result, int $courseid): ?array {
        $common = $this->sizes->common;

        // First archive : section 0, question bank sections, question bank and common content.
        $first = (object) ['number' => 0, 'name' => '', 'size' => $common + $this->sizes->questionbank,
            'questionbank' => true, 'sections' => []];
        $parts = [$first];
        foreach ($this->sizes->sections as $section) {
            if ($section->number == 0 || $section->hasqbank) {
                $first->sections[] = $section;
                $first->size += $section->size;
                if ($section->number == 0) {
                    $first->name = $section->name;
                }
            } else if ($section->activities > 0) {
                $parts[] = (object) ['number' => $section->number, 'name' => $section->name,
                    'size' => $common + $section->size, 'questionbank' => false, 'sections' => [$section]];
            }
        }
        usort($first->sections, function($a, $b) {
            return $a->number <=> $b->number;
        });

        // Every archive must be strictly under the limit given by the manager (0 : no limit).
        if ($this->threshold > 0) {
            foreach ($parts as $part) {
                if ($part->size >= $this->threshold) {
                    $result->add_step(get_string('backup_title_error', 'report_coursemanager'),
                        \html_writer::tag('p', get_string('backup_error_bysection_limit', 'report_coursemanager',
                            (object) [
                                'name' => s($part->name),
                                'size' => display_size($part->size),
                                'threshold' => display_size($this->threshold),
                                'link' => (new moodle_url('/backup/backup.php', ['id' => $courseid]))->out(),
                            ]), ['class' => 'text-danger']));
                    return null;
                }
            }
        }
        return $parts;
    }

    /**
     * Prefix of the file name of an archive, in the site language : "section0_", "section3_"...
     *
     * @param \stdClass $part Part (see plan_parts()).
     * @return string
     */
    protected function get_part_prefix(\stdClass $part): string {
        global $CFG;
        return get_string_manager()->get_string('backup_section_prefix', 'report_coursemanager', $part->number,
            $CFG->lang);
    }

    /**
     * Title of an archive in the backup popup, with its section, its size and its file name.
     *
     * @param \stdClass $part Part (see plan_parts()), with its file name.
     * @return string
     */
    protected function get_part_title(\stdClass $part): string {
        return get_string('backup_step_section_part', 'report_coursemanager', (object) [
            'name' => s($part->name),
            'size' => display_size($part->size),
            'file' => s($part->filename),
        ]);
    }

    /**
     * How to restore the archives, shown in the backup popup.
     *
     * @return string
     */
    protected function get_restore_help(): string {
        return get_string('backup_step_restore_bysection', 'report_coursemanager');
    }

    /**
     * Title of the step listing the archives in the backup popup.
     *
     * @param int $count Number of archives.
     * @return string
     */
    protected function get_split_title(int $count): string {
        return get_string('backup_title_bysection', 'report_coursemanager', $count);
    }
}
