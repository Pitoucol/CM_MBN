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
 * Library for Course Manager report.
 *
 * @package    report_coursemanager
 * @copyright  2022 Olivier VALENTIN
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();
require_once("$CFG->libdir/formslib.php");

global $COURSE, $OUTPUT, $PAGE, $CFG;

/**
 * Get comments for assign files.
 *
 * @param int $courseid Course ID.
 * @return array.
 */
function report_coursemanager_get_assign_comment($courseid) {
    global $DB, $CFG, $OUTPUT;

    // Retrieve course information.
    $course = $DB->get_record('course', ['id' => $courseid]);
    $modinfo = get_fast_modinfo($course);

    // Check heavy files and orphans files in assign activity.

    // FIRST TEST : heavy files.
    // Totals for all assigns in course, and list of heavy assigns.
    $assigncountfilesreturn = 0;
    $assignfilessizereturn = 0;
    $heavyassigns = [];

    // If there are assign in course, check files infos.
    foreach ($modinfo->get_instances_of('assign') as $assignid => $cminfo) {
        // Start count of total file sizes for an assign.
        $totalassignsize = 0;
        // Retrieve informations for this instance.
        $cm = get_coursemodule_from_instance('assign', $assignid);
        $context = context_module::instance($cm->id);
        // Retrieve all submissions for this instance.
        $fsdev = get_file_storage();
        $filesdev = $fsdev->get_area_files($context->id, 'assignsubmission_file', 'submission_files');

        // Start count of total files for an assign.
        $totalassigncountfiles = 0;
        // For each submission, check size to add it at total files size.
        foreach ($filesdev as $f) {
            if ($f->get_filesize() > 0) {
                $sizedev = $f->get_filesize();
                $totalassignsize += $sizedev;
                $totalassigncountfiles = $totalassigncountfiles + 1;
            }
        }

        // Add this assign to the course totals.
        $assigncountfilesreturn += $totalassigncountfiles;
        $assignfilessizereturn += $totalassignsize;
        // Total files size rounded in Mo.
        $roundedassignsize = (int) ceil($totalassignsize / 1048576);

        // If file crosses limit, add information.
        if ($roundedassignsize > get_config('report_coursemanager', 'unique_filesize_threshold')) {
            $heavyassigns[] = (['weight' => $roundedassignsize,
                'name' => format_string($cm->name, true, ['context' => $context])]);
        }
    }
    $comment = '';

    // If at least one heavy file, show warning.
    if (count($heavyassigns) > 0) {
        $comment .= "<span class='text-danger'>".get_string('warn_heavy_assign', 'report_coursemanager')."</span>"
        .$OUTPUT->help_icon('warn_heavy_assign', 'report_coursemanager', '');
        $comment .= "<ul>";

        // For each heavy file, shox name and size.
        foreach ($heavyassigns as $heavyassign) {
            $comment .= "<li>". $heavyassign['name'] ." (".$heavyassign['weight']."Mo)</li>";
        }
        $comment .= "</ul>";
    }

    // SECOND TEST : orphan submissions.
    // This check for submissions where student is not enrolled in course.
    $sqlassignsorphans = 'SELECT DISTINCT(a.name) AS assign
    FROM
        {files} f,
        {assignsubmission_file} asf,
        {assign} a,
        {user} u,
        {course} c,
        {course_modules} cm
    WHERE
       component LIKE \'assignsubmission_file\'
        AND asf.submission=f.itemid
        AND a.id = asf.assignment
        AND f.userid = u.id
        AND filename NOT LIKE \'.\'
        AND c.id = a.course
        AND c.id = ?
        AND a.id = cm.instance
        AND u.id  NOT IN
            (SELECT us.id
            FROM {course} course,
                {enrol} en,
                {user_enrolments} ue,
                {user} us
            WHERE c.id=course.id
                AND en.courseid = course.id
                AND ue.enrolid = en.id
                AND us.id = ue.userid
            )
    ';
    $paramsdbassignsorphans = [$courseid];
    $dbresultassignsorphans = $DB->get_records_sql($sqlassignsorphans, $paramsdbassignsorphans);

    // If at least one result, add warning and show orphan submissions.
    if (count($dbresultassignsorphans) > 0) {
        $comment .= "<span class='text-danger'>".get_string('warn_orphans', 'report_coursemanager')." </span>"
        .$OUTPUT->help_icon('warn_orphans', 'report_coursemanager', '');
        $comment .= "<ul>";
        foreach ($dbresultassignsorphans as $dbresultassignorphans) {
            $comment .= "<li>". format_string($dbresultassignorphans->assign, true,
                ['context' => context_course::instance($courseid)]) ."</li>";
        }
        $comment .= "</ul>";
    }

    // Return all comments, total files size and total number of files.
    $all = [$comment, $assignfilessizereturn, $assigncountfilesreturn];
    return $all;
}

/**
 * Get comments about heavy files for these specific activities :
 * label, forum, resource, folder.
 *
 * @param string $component The name of the component.
 * @param int $courseid Course ID.
 * @param string $filearea The name of the file area.
 * @return array.
 */
function report_coursemanager_get_files_comment($component, $courseid, $filearea) {
    global $DB, $CFG, $OUTPUT;

    // Check course information.
    $course = $DB->get_record('course', ['id' => $courseid]);
    $modinfo = get_fast_modinfo($course);

    // Heavy files and videos found in all instances of the component.
    $heavyfiles = [];
    $videos = [];

    // For each component, check files.
    foreach ($modinfo->get_instances_of($component) as $resourceid => $cminfo) {
        $cm = get_coursemodule_from_instance($component, $resourceid);
        $contextres = context_module::instance($cm->id);
        $fsres = get_file_storage();
        $filesrev = $fsres->get_area_files($contextres->id, 'mod_'.$component, $filearea);

        // For each file, check MIME type and size.
        foreach ($filesrev as $f) {

            // We remove files starting by "_s" and files with no size.
            if (substr($f->get_filename(), 0, 2) !== "s_" && $f->get_filesize() > 0) {
                // Size is rounded in Mo.
                $weight = (int) ceil($f->get_filesize() / 1048576);

                if (strpos($f->get_mimetype(), 'video') !== false && $weight >=
                get_config('report_coursemanager', 'unique_filesize_threshold')) {
                    // If file is a video AND exceeds file limit, add warning about Web TV.
                    $videos[] = (['weight' => $weight, 'name' => $f->get_filename()]);
                } else if ($weight > get_config('report_coursemanager', 'unique_filesize_threshold')) {
                    // If file is no video, just add warning about size.
                    $heavyfiles[] = (['weight' => $weight, 'name' => $f->get_filename()]);
                }
            }
        }
    }

    // Trigger comments to return.
    // If there are videos, add warning.
    $comment = '';
    if (count($videos) > 0) {
        $comment .= "<span class='text-danger'>".get_string('warn_videos', 'report_coursemanager')." </span>"
        .$OUTPUT->help_icon('warn_videos', 'report_coursemanager', '');
        $comment .= "<ul>";

        // For each video, show name and size.
        foreach ($videos as $video) {
            $comment .= "<li>". s($video['name']) ." (".$video['weight']."Mo)</li>";
        }
        $comment .= "</ul>";
    }

    // If heavy files detected, add warning.
    if (count($heavyfiles) > 0) {
        $comment .= "<span class='text-danger'>".get_string('warn_big_files', 'report_coursemanager')." </span>"
        .$OUTPUT->help_icon('warn_big_files', 'report_coursemanager', '');
        $comment .= "<ul>";

        // For each heavy file, show name and size.
        foreach ($heavyfiles as $heavyfile) {
            $comment .= "<li>". s($heavyfile['name']) ." (".$heavyfile['weight']."Mo)</li>";
        }
        $comment .= "</ul>";
    }
    $all = [$comment];
    return $all;
}

/**
 * DEPRECATED - This function has been moved in seperate file.
 * The reports call in courses is now using Hook API.
 * Push DIV zone in course home page to show reports.
 *
 * @return string.
 */
// function report_coursemanager_before_standard_top_of_body_html() {
//     global $DB, $PAGE, $USER;

//     if ($PAGE->url->compare(new moodle_url('/course/view.php'), URL_MATCH_BASE)) {
//         // If plugin param is set to show report, let's start.
//         $coursecontext = context_course::instance($PAGE->course->id);
//         $displayreportteacher = 0;
//         $isteacher = get_user_roles($coursecontext, $USER->id, false);

//         // If user has teacher role as defined in plugin settings, set variable to display reports.
//         if ($isteacher) {
//             $role = key($isteacher);
//             if ($isteacher[$role]->roleid == get_config('report_coursemanager', 'teacher_role_dashboard')) {
//                 $displayreportteacher = 1;
//             }
//         }

//         // Check if reports are enabled, and check if user has variable or capability (admin) to see reports.
//         if (get_config('report_coursemanager', 'show_report_in_course') != 0
//         && ($displayreportteacher == 1 || has_capability('report/coursemanager:viewreport', $coursecontext))
//         ) {
//             // If course is in trash category, add warning.
//             if ($PAGE->category->id == get_config('report_coursemanager', 'category_bin')) {
//                 $output = '';
//                 // JS function to push a div under admin nav.
//                 $warntextcoursetrash = get_string('warntextcoursetrash', 'report_coursemanager');
//                 $js = 'function warnCourseInTrash() {
//                     var container = document.getElementById("user-notifications");
//                     var warndiv_coursemanager = document.createElement("div");
//                     warndiv_coursemanager.id = "coursemanager_coursetrashwarn";
//                     warndiv_coursemanager.className = "alert alert-warning";
//                     warndiv_coursemanager.innerHTML = "'.$warntextcoursetrash.'";
//                     container.appendChild(warndiv_coursemanager);
//                 }
//                 warnCourseInTrash();
//                 ';
//                 $output .= $PAGE->requires->js_amd_inline($js);
//                 return $output;
//             } else {

//                 // First, retrieve all reports for course.
//                 $allreports = $DB->get_records('report_coursemanager_reports', ['course' => $PAGE->course->id]);
//                 // Create object to stock reports.
//                 $final = '';

//                 // Create an object for messages variables.
//                 $info = new stdClass();
//                 $info->courseid = $PAGE->course->id;
//                 $heavyurl = new moodle_url('/report/coursemanager/course_files.php', ['courseid' => $PAGE->course->id]);
//                 $info->heavy_link = "<a href='".$heavyurl."' >".
//                 get_string('more_information', 'report_coursemanager')."</a>";
//                 $deleteurl = new moodle_url('/report/coursemanager/delete_course.php', ['courseid' => $PAGE->course->id]);
//                 $info->delete_link = "<a href='".$deleteurl."' >".
//                 get_string('text_link_delete', 'report_coursemanager')."</a>";
//                 $reserturl = new moodle_url('/report/coursemanager/reset.php', ['courseid' => $PAGE->course->id]);
//                 $info->reset_link = "<a href='".$reserturl."' >".
//                 get_string('text_link_reset', 'report_coursemanager')."</a>";
//                 $info->no_teacher_time = get_config('report_coursemanager', 'last_access_teacher');
//                 $info->no_student_time = get_config('report_coursemanager', 'last_access_student');

//                 // If reports are shown in course with collapse menu under admin nav.
//                 $output = '';
//                 if (!empty($allreports)) {
//                     if (get_config('report_coursemanager', 'show_report_in_course') == 1) {
//                         // For each report, create <li> with text and links.
//                         foreach ($allreports as $report) {
//                             if ($report->report === "weight") {
//                                 $courseweight = $report->detail;
//                                 //break; // Leave the loop as soon as the value is found.
//                             }
//                             switch($report->report) {
//                                 case $report->report = 'heavy':
//                                     $info->size = display_size($courseweight, 0, 'MB');
//                                     $final .= "<li><i class='fa fa-thermometer-three-quarters text-danger fa-lg'></i>  ".
//                                     get_string('course_alert_heavy', 'report_coursemanager', $info)."</li>";
//                                     break;
//                                 case $report->report = 'no_visit_teacher':
//                                     $final .= "<li><i class='fa fa-graduation-cap text-info fa-lg'></i>  ".
//                                     get_string('course_alert_no_visit_teacher', 'report_coursemanager', $info)."</li>";
//                                     break;
//                                 case $report->report = 'no_visit_student':
//                                     $final .= "<li><i class='fa fa-group text-info fa-lg'></i>  ".
//                                     get_string('course_alert_no_visit_student', 'report_coursemanager', $info)."</li>";
//                                     break;
//                                 case $report->report = 'no_student':
//                                     $final .= "<li><i class='fa fa-user-o fa-lg text-warning'></i>  ".
//                                     get_string('course_alert_no_student', 'report_coursemanager', $info)."</li>";
//                                     break;
//                                 case $report->report = 'empty':
//                                     $final .= "<li><i class='fa fa-battery-empty fa-lg text-dark'></i>  ".
//                                     get_string('course_alert_empty', 'report_coursemanager', $info)."</li>";
//                                     break;
//                             }
//                         }

//                         $reportsorphans = $DB->get_records('report_coursemanager_orphans', ['course' => $PAGE->course->id]);
//                         if (!empty($reportsorphans)) {
//                             $final .= "<li><i class='fa fa-files-o fa-lg text-danger'></i>  ".
//                             get_string('course_alert_orphan_submissions', 'report_coursemanager', $info)."</li>";
//                         }

//                         // Generate HTML for collapse button and create.
//                         $button = '<button id=\"coursemanager_collapse_report\" class=\"btn btn-primary collasped\" '
//                         .'data-toggle=\"collapse\" data-target=\"#coursemanager_reports_zone\">'
//                         .get_string('collapse_show_report', 'report_coursemanager')
//                         .'</button><div id=\"coursemanager_reports_zone\" class=\"collapse alert alert-warning\"><ul>'
//                         .$final.'</ul></div>';

//                         // JS function to push a div under admin nav.
//                         $js = 'function reportZone() {
//                             var container = document.getElementById("user-notifications");
//                             var button = document.createElement("div");
//                             button.id = "coursemanager_collapse";
//                             button.class = "collapse";
//                             button.innerHTML = "'.$button.'";
//                             container.appendChild(button);
//                             document.addEventListener("DOMContentLoaded", function() {
//                                 var bouton = document.querySelector("#coursemanager_collapse button");
//                                 var collapse = new bootstrap.Collapse(document.querySelector("#coursemanager_collapse"));

//                                 bouton.addEventListener("click", function() {
//                                     collapse.toggle();
//                                 });
//                             });
//                         }
//                         reportZone();
//                         ';
//                         $output .= $PAGE->requires->js_amd_inline($js);
//                     } else if (get_config('report_coursemanager', 'show_report_in_course') == 2) {
//                         // If reports are shown with popover icons next to course title.
//                         foreach ($allreports as $report) {
//                             if ($report->report === "weight") {
//                                 $courseweight = $report->detail;
//                                 //break; // Leave the loop as soon as the value is found.
//                             }
//                             switch($report->report) {
//                                 case $report->report = 'heavy':
//                                     $info->size = display_size($courseweight, 0, 'MB');
//                                     $final .= '<li><button type=\"button\" '
//                                     .'class=\"report_coursemanager-reportbutton bg-danger heavy\" '
//                                     .'data-html=\"true\" data-toggle=\"popover\" data-placement=\"bottom\" '
//                                     .'title=\"'.get_string('heavy_course', 'report_coursemanager').'\" '
//                                     .'data-content=\"'.get_string('course_alert_heavy', 'report_coursemanager', $info)
//                                     .'\"><i class=\"fa fa-thermometer-three-quarters\"></i></button></li>';
//                                     break;
//                                 case $report->report = 'no_visit_teacher':
//                                     $final .= '<li><button type=\"button\" '
//                                     .'class=\"report_coursemanager-reportbutton bg-info no_visit_teacher\" '
//                                     .'data-html=\"true\" data-toggle=\"popover\" data-placement=\"bottom\" '
//                                     .'title=\"'.get_string('no_visit_teacher', 'report_coursemanager')
//                                     .'\" data-content=\"'
//                                     .get_string('course_alert_no_visit_teacher', 'report_coursemanager', $info)
//                                     .'\"><i class=\"fa fa-graduation-cap\"></i></button></li>';
//                                     break;
//                                 case $report->report = 'no_visit_student':
//                                     $final .= '<li><button type=\"button\" '
//                                     .'class=\"report_coursemanager-reportbutton bg-info no_visit_student\" '
//                                     .'data-html=\"true\" data-toggle=\"popover\" data-placement=\"bottom\" '
//                                     .'title=\"'.get_string('no_visit_student', 'report_coursemanager')
//                                     .'\" data-content=\"'
//                                     .get_string('course_alert_no_visit_student', 'report_coursemanager', $info)
//                                     .'\"><i class=\"fa fa-group\"></i></button></li>';
//                                     break;
//                                 case $report->report = 'no_student':
//                                     $final .= '<li><button type=\"button\" '
//                                     .'class=\"report_coursemanager-reportbutton bg-warning no_student\" '
//                                     .'data-html=\"true\" data-toggle=\"popover\" data-placement=\"bottom\" '
//                                     .'title=\"'.get_string('no_student', 'report_coursemanager')
//                                     .'\" data-content=\"'.get_string('course_alert_no_student', 'report_coursemanager', $info)
//                                     .'\"><i class=\"fa fa-user-o\"></i></button></li>';
//                                     break;
//                                 case $report->report = 'empty':
//                                     $final .= '<li><button type=\"button\" '
//                                     .'class=\"report_coursemanager-reportbutton bg-dark empty\" '
//                                     .'data-html=\"true\" data-toggle=\"popover\" data-placement=\"bottom\" '
//                                     .'title=\"'.get_string('no_content', 'report_coursemanager')
//                                     .'\" data-content=\"'.get_string('course_alert_empty', 'report_coursemanager', $info)
//                                     .'\"><i class=\"fa fa-battery-empty\"></i></button></li>';
//                                     break;
//                             }
//                         }

//                         $reportsorphans = $DB->get_records('report_coursemanager_orphans', ['course' => $PAGE->course->id]);
//                         if (!empty($reportsorphans)) {
//                             $final .= '<li><button type=\"button\" '
//                                     .'class=\"report_coursemanager-reportbutton bg-danger orphan_submissions\" '
//                                     .'data-html=\"true\" data-toggle=\"popover\" data-placement=\"bottom\" '
//                                     .'title=\"'.get_string('orphan_submissions_button', 'report_coursemanager')
//                                     .'\" data-content=\"'
//                                     .get_string('course_alert_orphan_submissions', 'report_coursemanager', $info)
//                                     .'\"><i class=\"fa fa-files-o\"></i></button></li>';
//                         }

//                         $js = 'function reportZone() {
//                             var container = document.querySelector(".page-context-header");
//                             var button = document.createElement("div");
//                             button.id = "coursemanager_popover";
//                             container.appendChild(button);
//                             var list = document.createElement("ul");
//                             list.innerHTML = "'.$final.'";
//                             list.id = "coursemanagerbuttons";
//                             button.appendChild(list);
//                             document.addEventListener("DOMContentLoaded", function() {
//                                 var popoverTrigger = document.querySelector(\'[data-toggle="popover"]\');
//                                 var popover = new bootstrap.Popover(popoverTrigger);
//                             });
//                         }
//                         reportZone();
//                         ';
//                         $output .= $PAGE->requires->js_amd_inline($js);
//                     }
//                 }
//                 return $output;
//             }
//         }
//     } else if ($PAGE->url->compare(new moodle_url('/course/index.php?categoryid='
//     .get_config('report_coursemanager', 'category_bin')), URL_MATCH_EXACT)) {
//         $output = '';
//         $warntextcategorytrash = get_string('warntextcategorytrash', 'report_coursemanager');
//         // JS function to push a div under admin nav.
//         $js = 'function warnCategoryTrash() {
//             var container = document.getElementById("user-notifications");
//             var warndiv_coursemanager = document.createElement("div");
//             warndiv_coursemanager.id = "coursemanager_trash_warn";
//             warndiv_coursemanager.className = "alert alert-warning";
//             warndiv_coursemanager.innerHTML = "'.$warntextcategorytrash.'";
//             container.appendChild(warndiv_coursemanager);
//         }
//         warnCategoryTrash();
//         ';
//         $output .= $PAGE->requires->js_amd_inline($js);
//         return $output;
//     } else {
//         return;
//     }
// }

/**
 * Add icon in navbar to provide a shortcut to Course Manager Dashboard.
 *
 * @return string HTML for the navbar
 */
function report_coursemanager_render_navbar_output() {
    global $OUTPUT;

    if (get_config('report_coursemanager', 'navbar_link') == 1) {
        $dashboardlink = new moodle_url('/report/coursemanager/view.php');
        $content = new \stdClass();
        // Plain URL, escaped by the template.
        $content->url = $dashboardlink->out(false);

        return $OUTPUT->render_from_template('report_coursemanager/navbar_link', $content);
    }
}

/**
 * Calculates course size on disk, user data included.
 *
 * All files of the course context and of its children (activities, blocks...) are
 * taken into account, including course backups and recycle bin. As Moodle stores
 * identical files only once on disk, each file content is counted once.
 *
 * @param int $courseid Course ID.
 * @return int Course size in bytes.
 */
function report_coursemanager_get_course_size($courseid) {
    global $DB;

    $context = context_course::instance($courseid);

    $sql = "SELECT SUM(content.filesize)
              FROM (SELECT DISTINCT f.contenthash, f.filesize
                      FROM {files} f
                      JOIN {context} ctx ON ctx.id = f.contextid
                     WHERE (f.contextid = :contextid OR ctx.path LIKE :path)
                       AND f.filename <> '.') content";
    $params = ['contextid' => $context->id, 'path' => $context->path . '/%'];

    return (int) $DB->get_field_sql($sql, $params);
}

/**
 * Calculates the course size: disk usage of the course without its backups.
 *
 * Same as report_coursemanager_get_course_size(), except the course backups
 * (component "backup" : manual, automated and activity backups). Files in the
 * recycle bin are counted.
 *
 * @param int $courseid Course ID.
 * @return int Course size in bytes.
 */
function report_coursemanager_get_course_size_without_backups($courseid) {
    global $DB;

    $context = context_course::instance($courseid);

    $sql = "SELECT SUM(content.filesize)
              FROM (SELECT DISTINCT f.contenthash, f.filesize
                      FROM {files} f
                      JOIN {context} ctx ON ctx.id = f.contextid
                     WHERE (f.contextid = :contextid OR ctx.path LIKE :path)
                       AND f.filename <> '.'
                       AND f.component <> :backup) content";
    $params = ['contextid' => $context->id, 'path' => $context->path . '/%', 'backup' => 'backup'];

    return (int) $DB->get_field_sql($sql, $params);
}

/**
 * Conditions excluding the files that are not part of a course backup (.mbz) without user data:
 * course backups, recycle bin, grades and user data (submissions, feedbacks, forum posts...).
 *
 * The conditions apply to the files table, aliased "f".
 *
 * @return array [string[] $conditions, array $params] conditions to join with AND, and their named parameters
 */
function report_coursemanager_get_mbz_conditions() {
    global $DB;

    // Components that are never in a backup without user data.
    $excludedcomponents = ['backup', 'tool_recyclebin', 'grade'];
    // File areas containing user data, by component.
    $excludedfileareas = [
        'mod_data' => ['content'],
        'mod_forum' => ['post', 'attachment'],
        'mod_glossary' => ['entry', 'attachment'],
        'mod_lesson' => ['essay_responses', 'essay_answers'],
        'mod_wiki' => ['attachments'],
        'mod_workshop' => ['submission_content', 'submission_attachment',
            'overallfeedback_content', 'overallfeedback_attachment'],
    ];

    [$insql, $params] = $DB->get_in_or_equal($excludedcomponents, SQL_PARAMS_NAMED, 'mbzcomp', false);
    $where = ['f.component ' . $insql];

    // Assign submissions and feedbacks, and question attempts responses.
    $where[] = $DB->sql_like('f.component', ':mbzassignsub', true, true, true);
    $params['mbzassignsub'] = 'assignsubmission\_%';
    $where[] = $DB->sql_like('f.component', ':mbzassignfeed', true, true, true);
    $params['mbzassignfeed'] = 'assignfeedback\_%';
    $where[] = '(f.component <> :mbzquestion OR ' . $DB->sql_like('f.filearea', ':mbzresponse', true, true, true) . ')';
    $params['mbzquestion'] = 'question';
    $params['mbzresponse'] = 'response\_%';

    foreach ($excludedfileareas as $component => $fileareas) {
        [$insql, $inparams] = $DB->get_in_or_equal($fileareas, SQL_PARAMS_NAMED, 'mbzarea', false);
        $key = 'mbzexcl' . count($params);
        $where[] = "(f.component <> :{$key} OR f.filearea {$insql})";
        $params[$key] = $component;
        $params += $inparams;
    }

    return [$where, $params];
}

/**
 * SQL conditions selecting the files of a course backup (.mbz) without user data.
 *
 * Files of the course context and of all its children (activities, blocks...), except
 * files that are not part of such a backup (see report_coursemanager_get_mbz_conditions()).
 * To be used with "{files} f JOIN {context} ctx".
 *
 * @param context_course $context Course context.
 * @return array SQL conditions and their parameters.
 */
function report_coursemanager_get_backup_files_where($context) {
    [$where, $params] = report_coursemanager_get_mbz_conditions();
    $where[] = '(f.contextid = :contextid OR ctx.path LIKE :path)';
    $where[] = "f.filename <> '.'";
    $params += ['contextid' => $context->id, 'path' => $context->path . '/%'];

    return [implode(' AND ', $where), $params];
}

/**
 * Calculates the size of a course backup (.mbz) without user data.
 *
 * Each file content is counted once (files with the same content are stored once
 * in a backup), and files that are not part of such a backup are excluded:
 * course backups, recycle bin and user data (submissions, feedbacks, forum posts...).
 *
 * @param int $courseid Course ID.
 * @return int Size of the course backup in bytes, before compression.
 */
function report_coursemanager_get_course_backup_size($courseid) {
    global $DB;

    [$where, $params] = report_coursemanager_get_backup_files_where(context_course::instance($courseid));

    $sql = 'SELECT SUM(content.filesize)
              FROM (SELECT DISTINCT f.contenthash, f.filesize
                      FROM {files} f
                      JOIN {context} ctx ON ctx.id = f.contextid
                     WHERE ' . $where . ') content';

    return (int) $DB->get_field_sql($sql, $params);
}

/**
 * Calculates in one query the three sizes of a course, for the nightly task : the same values as
 * report_coursemanager_get_course_size(), report_coursemanager_get_course_size_without_backups()
 * and report_coursemanager_get_course_backup_size().
 *
 * The files of the course are read once and grouped by content (each content is counted once). For each
 * content, the query records whether it is used outside the course backups and in a backup without user data,
 * then adds up the sizes.
 *
 * @param int $courseid Course ID.
 * @return array disk (size on disk), course (without the backups), mbz (backup without user data), in bytes
 */
function report_coursemanager_get_course_sizes($courseid) {
    global $DB;

    $context = context_course::instance($courseid);
    [$mbzwhere, $params] = report_coursemanager_get_mbz_conditions();
    $params += ['contextid' => $context->id, 'path' => $context->path . '/%', 'backup' => 'backup'];

    $sql = 'SELECT SUM(content.filesize) AS disk,
                   SUM(content.filesize * content.incourse) AS course,
                   SUM(content.filesize * content.inmbz) AS mbz
              FROM (SELECT f.contenthash, f.filesize,
                           MAX(CASE WHEN f.component <> :backup THEN 1 ELSE 0 END) AS incourse,
                           MAX(CASE WHEN ' . implode(' AND ', $mbzwhere) . ' THEN 1 ELSE 0 END) AS inmbz
                      FROM {files} f
                      JOIN {context} ctx ON ctx.id = f.contextid
                     WHERE (f.contextid = :contextid OR ctx.path LIKE :path)
                       AND f.filename <> \'.\'
                  GROUP BY f.contenthash, f.filesize) content';
    $sizes = $DB->get_record_sql($sql, $params);

    return [
        'disk' => (int)($sizes->disk ?? 0),
        'course' => (int)($sizes->course ?? 0),
        'mbz' => (int)($sizes->mbz ?? 0),
    ];
}

/**
 * Calculates course weight aggregation - average and median.
 *
 * @return object Containing median and course size average.
 */
function calculate_aggregation_coursesize() {
    global $DB;
    // Create request to retrieve all "weight" reports to calculate global coursesize. Null Weights are  excluded.
    $select = 'report LIKE \'weight\' AND detail IS NOT NULL';
    $params = array();
    // As "detail" is e longtext field, course size is transformed in int with CAST function).
    $weights = $DB->get_records_select('report_coursemanager_reports', $select, $params, 'CAST(detail AS DECIMAL) ASC');

    // All weights are arrayed so we can calculte average and median.
    $weightsarray = array_column($weights, 'detail');

    // If there is no weight reports.
    if (empty($weightsarray)) {
        return null;
    } else {
        // Sort array and count all entries and sum.
        $sum = array_sum($weightsarray);
        sort($weightsarray);
        $length = count($weightsarray);

        // Create object to return median and average.
        $aggregations = new stdClass();

        // Average calculation.
        $aggregations->average = round($sum / $length);

        // Median calculation.
        $middle_index = floor(($length - 1) / 2);
        if ($length % 2) {
            $aggregations->median = $weightsarray[$middle_index];
        } else {
            $low = $weightsarray[$middle_index];
            $high = $weightsarray[$middle_index + 1];
            $aggregations->median = ($low + $high) / 2;
        }

        return $aggregations;
    }
}

/**
 * Retrieves maximum course size report in table report_coursemanager_reports.
 *
 * @return int Max size course.
 */
function max_size_course() {
    global $DB;
    $sql = "SELECT DISTINCT(MAX(CAST(detail AS DECIMAL))) AS max
        FROM {report_coursemanager_reports}
        WHERE report = ?
    ";
    $maxsize = $DB->get_record_sql($sql, array('report' => 'weight'));
    return $maxsize;
}

/**
 * Generates icon for comparison between a course size and median course size.
 *
 * @param int $course_weight Course weight.
 * @param int $median Median calculated with calculate_aggregation_coursesize function.
 * @return string Icon that indicates if course size is higher, lower or equal to median.
 */
function aggregation_median($course_weight, $median) {
    if (is_null($course_weight) || empty($course_weight)) {
        $icon_median = '<i class="fa fa-question-circle fa-2x text-info" aria-hidden="true"></i>';
    } elseif ($course_weight < $median) {
        $icon_median = '<i class="fa fa-arrow-circle-down fa-2x text-success" aria-hidden="true"></i>';
    } elseif ($course_weight > $median) {
        $icon_median = '<i class="fa fa-arrow-circle-up fa-2x text-danger" aria-hidden="true"></i>';
    } elseif ($course_weight == $median) {
        $icon_median = '<i class="fa fa-pause-circle fa-2x fa-rotate-90 text-info" aria-hidden="true"></i>';
    }

    return $icon_median;
}

/**
 * Generates icon for comparison between a course size and average course size.
 *
 * @param int $course_weight Course weight.
 * @param int $average Average calculated with calculate_aggregation_coursesize function.
 * @return string Icon that indicates if course size is higher, lower or equal to average.
 */
function aggregation_average($course_weight, $average) {
    if (is_null($course_weight) || empty($course_weight)) {
        $icon_average = '<i class="fa fa-question-circle fa-2x text-info" aria-hidden="true"></i>';
    } elseif ($course_weight < $average) {
        $icon_average = '<i class="fa fa-arrow-circle-down fa-2x text-success" aria-hidden="true"></i>';
    } elseif ($course_weight > $average) {
        $icon_average = '<i class="fa fa-arrow-circle-up fa-2x text-danger" aria-hidden="true"></i>';
    } else {
        $icon_average = '<i class="fa fa-pause-circle fa-2x fa-rotate-90 text-info" aria-hidden="true"></i>';
    }

    return $icon_average;
}

/**
 * Creates a table cell with a value used by DataTables to sort the column.
 *
 * @param string $content Cell content.
 * @param int $order Value used to sort the column (for example a size in bytes).
 * @return html_table_cell
 */
function report_coursemanager_sortable_cell($content, $order) {
    $cell = new html_table_cell($content);
    $cell->attributes['data-order'] = $order;
    return $cell;
}

/**
 * Check if an optional feature is enabled in plugin settings.
 *
 * A setting that has never been saved (for example a new setting before the admin
 * visits the plugin settings) is considered as enabled, as its default value.
 *
 * @param string $name Setting name.
 * @return bool
 */
function report_coursemanager_is_enabled($name) {
    $value = get_config('report_coursemanager', $name);
    return ($value === false) || ($value == 1);
}

/**
 * Number of file aliases that a backup would lose, for several courses, as counted by the nightly task.
 *
 * @param int[] $courseids
 * @return array number of aliases indexed by course id ; courses not checked yet are missing
 */
function report_coursemanager_get_alias_reports($courseids) {
    global $DB;
    if (empty($courseids)) {
        return [];
    }
    [$insql, $params] = $DB->get_in_or_equal($courseids, SQL_PARAMS_NAMED);
    $params['report'] = \report_coursemanager\local\alias\scanner::REPORT;
    $counts = [];
    $records = $DB->get_recordset_select('report_coursemanager_reports', "course $insql AND report = :report",
        $params, '', 'id, course, detail');
    foreach ($records as $record) {
        $counts[$record->course] = (int)$record->detail;
    }
    $records->close();
    return $counts;
}

/**
 * Cell of the alias column of the "Downloads and exports" tab.
 *
 * Red cross with the number of aliases a backup would lose and a link to the alias page of the course,
 * green check when there is none, nothing when the course has not been checked yet.
 *
 * @param int $courseid Course ID.
 * @param int|null $count Number of aliases that would be lost, null if the course has not been checked.
 * @param context_course $context Course context.
 * @return html_table_cell
 */
function report_coursemanager_alias_cell($courseid, $count, $context) {
    if ($count === null) {
        return report_coursemanager_sortable_cell(
            html_writer::span(get_string('alias_notchecked', 'report_coursemanager'), 'text-muted small'), -1);
    }
    if ($count === 0) {
        return report_coursemanager_sortable_cell('<i class="fa fa-check text-success" aria-hidden="true"></i> '
            . html_writer::span(get_string('alias_none', 'report_coursemanager'), 'sr-only visually-hidden'), 0);
    }
    $content = html_writer::span('<i class="fa fa-times" aria-hidden="true"></i> '
        . get_string('alias_count', 'report_coursemanager', $count), 'text-danger text-nowrap');
    if (has_capability('report/coursemanager:convertaliases', $context)) {
        $content .= html_writer::div(html_writer::link(
            new moodle_url('/report/coursemanager/alias_files.php', ['id' => $courseid]),
            get_string('alias_fix', 'report_coursemanager')));
    }
    return report_coursemanager_sortable_cell($content, $count);
}

/**
 * Cell of the "Potential losses" column of the "Downloads and exports" tab : the declared plugins used in the
 * course, with the name chosen by the administrator and the number of uses.
 *
 * @param int[] $counts number of uses indexed by frankenstyle name (plugins used in the course only)
 * @param string[] $plugins names shown to teachers indexed by frankenstyle name, in the order of the setting
 * @return html_table_cell
 */
function report_coursemanager_lost_activities_cell($counts, $plugins) {
    $lines = [];
    foreach ($plugins as $component => $label) {
        if (!empty($counts[$component])) {
            $lines[] = html_writer::div(get_string('lostactivities_count', 'report_coursemanager',
                (object)['name' => format_string($label), 'count' => $counts[$component]]), 'text-nowrap');
        }
    }
    // Sorted on the total number of uses.
    return report_coursemanager_sortable_cell(implode('', $lines), array_sum($counts));
}

/**
 * Date of the last download of the backup of a course, and user who downloaded it, for the download column of
 * the "Downloads and exports" tab.
 *
 * @param stdClass|null $download Record from \report_coursemanager\local\backup\manager::get_last_downloads().
 * @return string HTML, empty when the backup has never been downloaded.
 */
function report_coursemanager_last_download($download) {
    if (!$download) {
        return '';
    }
    // One line for the date, one for the user.
    $date = userdate($download->timedownloaded, get_string('strftimedatetimeshort', 'langconfig'));
    return html_writer::div(get_string('backup_last_download_date', 'report_coursemanager', $date), 'small text-muted mt-1')
        . html_writer::div(s(fullname($download)), 'small text-muted');
}

/**
 * Cell of the "Backup done" column of the "Downloads and exports" tab : a checkbox saved by
 * report_coursemanager/backupdone, then the date and the user of the state, each on its own line.
 *
 * @param stdClass $course Course.
 * @param bool $done True when the backup process of the course is marked done.
 * @param array $info Date and user of the state (keys date, user), empty strings when not done.
 * @param bool $canedit Whether the user can change the state (otherwise the checkbox is disabled).
 * @return html_table_cell
 */
function report_coursemanager_backup_done_cell($course, $done, $info, $canedit) {
    $attributes = [
        'type' => 'checkbox',
        'class' => 'coursemanager-backupdone',
        'data-courseid' => $course->id,
        'id' => 'coursemanager-backupdone-' . $course->id,
    ];
    if ($done) {
        $attributes['checked'] = 'checked';
    }
    if (!$canedit) {
        $attributes['disabled'] = 'disabled';
    }
    $content = html_writer::div(html_writer::empty_tag('input', $attributes)
        . html_writer::label(get_string('table_backup_done', 'report_coursemanager'), $attributes['id'], false,
            ['class' => 'sr-only visually-hidden']))
        . html_writer::div(s($info['date']), 'small text-muted text-nowrap coursemanager-backupdone-date')
        . html_writer::div(s($info['user']), 'small text-muted coursemanager-backupdone-user');
    // Sorted on the state.
    return report_coursemanager_sortable_cell($content, $done ? 1 : 0);
}

/**
 * Cell of the Wiris column of the "Downloads and exports" tab, from the last check of the Wiris page of the course.
 *
 * Never checked : a "Check" link. Checked : a green tick when no formula is left (converted, or none), a red cross
 * when formulas are left to convert, the date of the check and a "Check again" link.
 *
 * @param int $courseid Course ID.
 * @param stdClass|null $check Result of the last check (formulas, time), null if the course has never been checked.
 * @param bool $canconvert Whether the user can open the Wiris page of the course.
 * @return string HTML
 */
function report_coursemanager_wiris_cell($courseid, $check, $canconvert) {
    $url = new moodle_url('/report/coursemanager/wiris_files.php', ['id' => $courseid]);
    if (!$check) {
        return $canconvert ? html_writer::link($url, get_string('wiris_check', 'report_coursemanager')) : '';
    }
    if ($check->formulas == 0) {
        $content = html_writer::span('<i class="fa fa-check" aria-hidden="true"></i>', 'text-success')
            . html_writer::span(get_string('wiris_status_ok', 'report_coursemanager'), 'sr-only visually-hidden');
    } else {
        $content = html_writer::span('<i class="fa fa-times" aria-hidden="true"></i>', 'text-danger')
            . html_writer::span(get_string('wiris_status_todo', 'report_coursemanager'), 'sr-only visually-hidden');
    }
    $content .= html_writer::div(get_string('wiris_checked_on', 'report_coursemanager',
        userdate($check->time, get_string('strftimedatetimeshort', 'langconfig'))), 'small text-muted');
    if ($canconvert) {
        $content .= html_writer::div(html_writer::link($url, get_string('wiris_recheck', 'report_coursemanager')), 'small');
    }
    return $content;
}

/**
 * Generates the "Downloads and exports" tab of the teachers dashboard.
 *
 * For each course of the teacher : last backup date, download link of this backup,
 * and a button to launch a new backup with the site default settings.
 *
 * @param int $userid User ID.
 * @return string HTML.
 */
function report_coursemanager_render_exports_tab($userid) {
    global $CFG, $OUTPUT, $PAGE, $SESSION;

    $output = '';

    // Steps of the backup just launched, shown once in a popup that the user can close.
    if (!empty($SESSION->report_coursemanager_backupreport)) {
        $report = $SESSION->report_coursemanager_backupreport;
        unset($SESSION->report_coursemanager_backupreport);
        // Steps separated by a horizontal line.
        $steps = [];
        foreach ($report['steps'] as $step) {
            $steps[] = html_writer::tag('h3', $step['title'], ['class' => 'coursemanager-step-title'])
                . html_writer::div($step['html'], 'coursemanager-step');
        }
        $stepshtml = implode(html_writer::empty_tag('hr', ['class' => 'coursemanager-step-separator']), $steps);
        $output .= html_writer::div(html_writer::div($stepshtml, 'coursemanager-backup-steps'), '', [
            'id' => 'coursemanager-backupreport',
            'data-title' => $report['title'],
            'hidden' => 'hidden',
        ]);
        $PAGE->requires->js_call_amd('report_coursemanager/backupreport', 'init', ['coursemanager-backupreport']);
    }


    // Text search, as in the reports tab.
    $output .= html_writer::start_div('coursemanager-toolbar mb-3 d-flex flex-wrap gap-2 align-items-center');
    $output .= html_writer::tag('label', get_string('search') . ' : ', ['for' => 'coursemanager-search', 'class' => 'h5']);
    $output .= html_writer::tag('input', '', [
        'type'        => 'text',
        'id'          => 'coursemanager-search',
        'class'       => 'form-control w-50',
        'placeholder' => get_string('text_filter', 'report_coursemanager'),
    ]);
    $output .= html_writer::end_div();

    // Filter buttons on the "Backup done" state, as in the reports tab (row classes read by coursetable.js).
    $output .= html_writer::start_div('coursemanager-toolbar mb-3 d-flex flex-wrap gap-2 align-items-center');
    $filters = [
        'filterrow' => ['icon' => 'fa-list', 'class' => '', 'label' => get_string('all_courses', 'report_coursemanager')],
        'backup-done' => ['icon' => 'fa-check-square-o', 'class' => 'text-success',
            'label' => get_string('backup_filter_done', 'report_coursemanager')],
        'backup-todo' => ['icon' => 'fa-square-o', 'class' => 'text-danger',
            'label' => get_string('backup_filter_todo', 'report_coursemanager')],
    ];
    foreach ($filters as $token => $def) {
        $icon = html_writer::tag('i', '', ['class' => "fa fa-lg {$def['icon']} {$def['class']}"]);
        $output .= html_writer::tag('button', $icon . ' ' . $def['label'], [
            'type' => 'button',
            'class' => 'btn btn-outline-primary coursemanager-filter-btn' . ($token === 'filterrow' ? ' active' : ''),
            'data-filter' => $token,
        ]);
    }
    $output .= html_writer::end_div();

    // Checks to do before exporting a course, shown under the search and the page length menu (coursetable.js).
    $checks = [get_string('exports_intro_alias', 'report_coursemanager'),
        get_string('exports_intro_wiris', 'report_coursemanager')];
    // Only when the administrator has declared plugins missing on the destination site.
    $lostplugins = \report_coursemanager\local\lostactivities\checker::get_plugins();
    if ($lostplugins) {
        $checks[] = get_string('exports_intro_plugins', 'report_coursemanager');
    }
    $output .= html_writer::div(html_writer::tag('p', get_string('exports_intro', 'report_coursemanager'), ['class' => 'mb-1'])
        . html_writer::alist($checks, ['class' => 'mb-0']), 'alert alert-info coursemanager-tableintro',
        ['id' => 'courseexports-intro']);

    // Same courses as in the reports tab : courses where the user has the dashboard teacher role, except the
    // courses in the trash category, which are not to be exported (they stay in the reports tab, to be restored).
    $teacherrole = get_config('report_coursemanager', 'teacher_role_dashboard');
    $bin = (int)get_config('report_coursemanager', 'category_bin');
    $courses = [];
    foreach (enrol_get_users_courses($userid, false, '', 'fullname ASC') as $course) {
        if ($bin && $course->category == $bin) {
            continue;
        }
        $roles = get_user_roles(context_course::instance($course->id), $userid, false);
        if (!empty($roles) && reset($roles)->roleid == $teacherrole) {
            $courses[] = $course;
        }
    }
    if (empty($courses)) {
        return $output . html_writer::div(get_string('no_course_to_show', 'report_coursemanager'), 'alert alert-primary');
    }

    $showalias = report_coursemanager_is_enabled('enable_column_alias');
    $showwiris = report_coursemanager_is_enabled('enable_column_wiris');
    // Results of the last checks of the Wiris page of each course.
    $wirischecks = $showwiris ? \report_coursemanager\local\wiris\manager::get_checks(array_map(function($course) {
        return $course->id;
    }, $courses)) : [];
    $showlastbackup = report_coursemanager_is_enabled('enable_column_lastbackup');
    // Size of each backup archive, compared with the split threshold (MB, 0 = no split : no colour).
    // Archives must stay strictly under 98 % of the threshold (margin for the XML of the backup, same rule as
    // \report_coursemanager\local\backup\manager::get_archive_limit()) : an archive reaching this limit is shown in red.
    $splitthreshold = (int)floor((int)get_config('report_coursemanager', 'backup_split_threshold') * 1024 * 1024 * 0.98);
    $showprogress = report_coursemanager_is_enabled('enable_column_progress');
    // Potential losses : only when plugins missing on the destination site are declared.
    $showlost = $lostplugins && report_coursemanager_is_enabled('enable_column_lostactivities');
    // Last download of the backup of each course (download_backup.php), shown under the download links.
    $lastdownloads = \report_coursemanager\local\backup\manager::get_last_downloads(array_map(function($course) {
        return $course->id;
    }, $courses));
    $pendingbackups = [];
    $manager = new \report_coursemanager\local\backup\manager($userid);
    // Backups launched by the user for these courses, read in one query instead of three per course.
    $manager->preload_controllers(array_map(function($course) {
        return $course->id;
    }, $courses));

    // Columns : course name, aliases, Wiris, potential losses, last backup, download (size and link of each
    // archive), action, progress.
    $table = new html_table();
    $table->id = 'courseexports';
    $table->attributes['class'] = 'admintable generaltable browse_courses w-100 coursemanager-exports';
    // The table is sorted by course name when the page opens (class read by coursetable.js).
    $namehead = new html_table_cell(get_string('table_course_name', 'report_coursemanager'));
    $namehead->attributes['class'] = 'coursemanager-defaultorder';
    $table->head = [$namehead];
    if ($showalias) {
        // File aliases lost by a backup, counted by the nightly course content task.
        $table->head[] = get_string('table_alias', 'report_coursemanager') .
            $OUTPUT->help_icon('table_alias', 'report_coursemanager');
        $aliasreports = report_coursemanager_get_alias_reports(array_map(function($course) {
            return $course->id;
        }, $courses));
    }
    if ($showwiris) {
        // Result of the last check and links to the Wiris page of the course : not sortable (class read by coursetable.js).
        $wirishead = new html_table_cell(get_string('table_wiris', 'report_coursemanager') .
            $OUTPUT->help_icon('table_wiris_status', 'report_coursemanager'));
        $wirishead->attributes['class'] = 'coursemanager-nosort';
        $table->head[] = $wirishead;
    }
    if ($showlost) {
        $table->head[] = get_string('table_lost_activities', 'report_coursemanager') .
            $OUTPUT->help_icon('table_lost_activities', 'report_coursemanager');
        // Uses of the declared plugins in all the courses of the page : one query per plugin type.
        $lostcounts = \report_coursemanager\local\lostactivities\checker::count_in_courses(
            array_map(function($course) {
                return $course->id;
            }, $courses), $lostplugins);
    }
    if ($showlastbackup) {
        $table->head[] = get_string('table_last_backup', 'report_coursemanager');
    }
    // Download and action columns are not sortable (class read by coursetable.js).
    $nosort = function($text) {
        $cell = new html_table_cell($text);
        $cell->attributes['class'] = 'coursemanager-nosort';
        return $cell;
    };
    $table->head[] = $nosort(get_string('table_download', 'report_coursemanager'));
    $table->head[] = $nosort(get_string('table_backup_action', 'report_coursemanager'));
    if ($showprogress) {
        $table->head[] = get_string('table_backup_progress', 'report_coursemanager');
    }
    // "Backup done" state, set by the teachers : always shown (no setting), sortable.
    $table->head[] = get_string('table_backup_done', 'report_coursemanager') .
        $OUTPUT->help_icon('table_backup_done', 'report_coursemanager');
    $donestates = \report_coursemanager\local\backup\tracking::get_states(array_map(function($course) {
        return $course->id;
    }, $courses));
    $PAGE->requires->js_call_amd('report_coursemanager/backupdone', 'init');

    foreach ($courses as $course) {
        $context = context_course::instance($course->id);
        // Most recent backup : one file, or all the parts of a split backup.
        $files = $manager->get_last_backup_files($course->id);
        $file = $files ? reset($files) : null;
        $failed = $manager->is_backup_failed($course->id);

        $namecell = html_writer::link(new moodle_url('/course/view.php', ['id' => $course->id]),
            format_string($course->fullname, true, ['context' => $context]));

        if ($file) {
            $lastbackupcell = report_coursemanager_sortable_cell(
                userdate($file->get_timecreated(), get_string('strftimedatetimeshort', 'langconfig')),
                $file->get_timecreated());
        } else {
            $lastbackupcell = report_coursemanager_sortable_cell(
                html_writer::tag('i', get_string('no_backup', 'report_coursemanager')), 0);
        }

        // Progress of the backups in progress, updated in the page by backupprogress.js
        // with the Moodle asynchronous backup progress web service.
        $pending = $failed ? [] : $manager->get_pending_backups($course->id);
        if ($pending) {
            $progress = 0;
            foreach ($pending as $backup) {
                $progress += (float)$backup->progress;
            }
            $percent = (int)round(100 * $progress / count($pending));
            $progresscell = new html_table_cell($percent . ' %');
            $progresscell->id = 'coursemanager-progress-' . $course->id;
            $progresscell->attributes['data-order'] = $percent;
            // Backups to follow, given to backupprogress.js outside the table (rows of other table pages
            // are not in the page). Followed even when the progress column is hidden, to reload the page
            // when they are finished.
            $pendingbackups[] = [
                'cellid' => $progresscell->id,
                'contextid' => $context->id,
                'backupids' => array_map(function($backup) {
                    return $backup->backupid;
                }, $pending),
            ];
        } else {
            $progresscell = report_coursemanager_sortable_cell('', -1);
        }

        if ($failed) {
            // The last backup launched has failed or is blocked : shown instead of the download link.
            $downloadcell = html_writer::span('<i class="fa fa-exclamation-triangle" aria-hidden="true"></i> '
                . get_string('backup_potential_error', 'report_coursemanager'), 'text-danger');
        } else if ($files) {
            // For each archive (one, or one per part of a split backup), on one line : its size on the left, red over
            // the split threshold and green under it, and its download button on the right.
            $candownload = has_capability('moodle/backup:downloadfile', $context);
            // Archives of a backup with one archive per section : "section<number>_" prefix in the site language.
            $sectionword = rtrim(get_string_manager()->get_string('backup_section_prefix', 'report_coursemanager', '',
                $CFG->lang), '_');
            $parts = [];
            foreach ($files as $index => $partfile) {
                $size = $partfile->get_filesize();
                $sizeclass = !$splitthreshold ? '' : (($size >= $splitthreshold) ? 'text-danger' : 'text-success');
                $part = html_writer::span(display_size($size),
                    'small font-weight-bold fw-bold text-nowrap mr-2 me-2 ' . $sizeclass);
                if ($candownload) {
                    if (preg_match('/^([^\W\d_]+)(\d+)_/u', $partfile->get_filename(), $prefix)
                            && $prefix[1] === $sectionword) {
                        $label = get_string('download_section', 'report_coursemanager', (int)$prefix[2]);
                    } else if (count($files) > 1) {
                        $label = get_string('download_part', 'report_coursemanager', $index + 1);
                    } else {
                        $label = get_string('download_backup', 'report_coursemanager');
                    }
                    $part .= html_writer::link(\report_coursemanager\local\backup\manager::get_download_url($partfile),
                        '<i class="fa fa-download" aria-hidden="true"></i> ' . $label,
                        ['class' => 'btn btn-outline-primary btn-sm rounded', 'title' => $partfile->get_filename()]);
                }
                $parts[] = html_writer::div($part, 'd-flex align-items-center justify-content-center mb-1');
            }
            $downloadcell = implode('', $parts) . report_coursemanager_last_download($lastdownloads[$course->id] ?? null);
        } else {
            $downloadcell = '';
        }

        // Choices of the backup menus : each choice is a small form sent by POST with the sesskey.
        // Bootstrap 4 (Moodle 4.5) and 5 (Moodle 5.x) attributes of the menus are both set.
        $actionform = function($action, $label, $params = []) use ($course) {
            $inputs = '';
            foreach (['courseid' => $course->id, 'action' => $action, 'sesskey' => sesskey()] + $params as $name => $value) {
                $inputs .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $name, 'value' => $value]);
            }
            return html_writer::tag('form',
                $inputs . html_writer::tag('button', $label, ['type' => 'submit', 'class' => 'dropdown-item']),
                ['method' => 'post', 'action' => (new moodle_url('/report/coursemanager/backup_course.php'))->out(false),
                    'class' => 'm-0']);
        };
        if (!has_capability('moodle/backup:backupcourse', $context)) {
            $actioncell = '';
        } else if ($failed) {
            // After a potential error : relaunch the backup, or go to the Moodle backup page.
            $actioncell = '
                <div class="dropdown">
                    <a class="btn btn-outline-danger dropdown-toggle" href="#" role="button"
                    data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    ' . get_string('backup_error_actions', 'report_coursemanager') . '
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-end">
                        ' . $actionform('relaunch', get_string('relaunch_backup', 'report_coursemanager')) . '
                        ' . $actionform('manual', get_string('manual_backup', 'report_coursemanager')) . '
                    </div>
                </div>
            ';
        } else if ($manager->is_backup_pending($course->id)) {
            $actioncell = html_writer::span('<i class="fa fa-spinner fa-spin" aria-hidden="true"></i> '
                . get_string('backup_in_progress', 'report_coursemanager'), 'text-info');
        } else {
            // Backup : restorable archives split automatically under the threshold, or one archive per section.
            $actioncell = '
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button"
                    data-toggle="dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    ' . get_string('launch_backup', 'report_coursemanager') . '
                    </button>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-end">
                        ' . $actionform('backup', get_string('backup_mode_auto', 'report_coursemanager'),
                            ['mode' => 'auto']) . '
                        ' . $actionform('backup', get_string('backup_mode_section', 'report_coursemanager'),
                            ['mode' => 'section']) . '
                    </div>
                </div>
            ';
        }

        // Same order as the headers.
        $row = [$namecell];
        if ($showalias) {
            $row[] = report_coursemanager_alias_cell($course->id, $aliasreports[$course->id] ?? null, $context);
        }
        if ($showwiris) {
            // Result of the last check : nothing is checked here, the Wiris page of the course does it when opened.
            $row[] = report_coursemanager_wiris_cell($course->id, $wirischecks[$course->id] ?? null,
                has_capability('report/coursemanager:convertwiris', $context));
        }
        if ($showlost) {
            $row[] = report_coursemanager_lost_activities_cell($lostcounts[$course->id] ?? [], $lostplugins);
        }
        if ($showlastbackup) {
            $row[] = $lastbackupcell;
        }
        $row[] = $downloadcell;
        $row[] = $actioncell;
        if ($showprogress) {
            $row[] = $progresscell;
        }
        $state = $donestates[$course->id] ?? null;
        $done = $state && !empty($state->done);
        $row[] = report_coursemanager_backup_done_cell($course, $done,
            \report_coursemanager\local\backup\tracking::get_info($state),
            has_capability('report/coursemanager:markexportdone', $context));

        // Classes read by the filter buttons (coursetable.js).
        $table->rowclasses[] = 'filterrow ' . ($done ? 'backup-done' : 'backup-todo');
        $table->data[] = $row;
    }

    $output .= html_writer::table($table);

    // Progress of the backups in progress, and page reload when they are all finished.
    if ($pendingbackups) {
        $output .= html_writer::div('', '', ['id' => 'coursemanager-pendingbackups', 'hidden' => 'hidden',
            'data-pending' => json_encode($pendingbackups)]);
        $PAGE->requires->js_call_amd('report_coursemanager/backupprogress', 'init', ['coursemanager-pendingbackups']);
    }

    return $output;
}

/**
 * Adds the alias page and the Wiris page of the course to the course "More" menu.
 *
 * Moodle calls this function of a report plugin with the course reports node : the link is added to its
 * parent, the course node, so that it is shown directly in the "More" menu.
 *
 * @param navigation_node $navigation Course reports node.
 * @param stdClass $course Course.
 * @param context $context Course context.
 */
function report_coursemanager_extend_navigation_course($navigation, $course, $context) {
    if ($course->id == SITEID) {
        return;
    }
    $node = $navigation->parent ?: $navigation;
    if (has_capability('report/coursemanager:convertaliases', $context)) {
        $node->add(get_string('alias_menuentry', 'report_coursemanager'),
            new moodle_url('/report/coursemanager/alias_files.php', ['id' => $course->id]),
            navigation_node::TYPE_SETTING, null, 'report_coursemanager_aliases', new pix_icon('i/files', ''));
    }
    if (has_capability('report/coursemanager:convertwiris', $context)) {
        $node->add(get_string('wiris_menuentry', 'report_coursemanager'),
            new moodle_url('/report/coursemanager/wiris_files.php', ['id' => $course->id]),
            navigation_node::TYPE_SETTING, null, 'report_coursemanager_wiris', new pix_icon('i/settings', ''));
    }
}

/**
 * Counts, in one query, the users having some roles in a course and those of them who visited the course recently.
 *
 * Used by the nightly visit tasks. A user visited the course when their last access is less than $days full days old
 * (same rule as before : floor((now - last access) / 86400) <= $days). Users who never accessed the course have no
 * last access and are not visitors.
 *
 * @param int $courseid Course ID.
 * @param int[] $roleids Roles to count (role assignments in the course context, as get_role_users()).
 * @param int $days Number of days.
 * @param int $now Current time.
 * @return stdClass users (number of users with these roles), visitors (number of them who visited the course)
 */
function report_coursemanager_count_visitors($courseid, array $roleids, $days, $now) {
    global $DB;

    $context = context_course::instance($courseid);
    [$insql, $params] = $DB->get_in_or_equal($roleids, SQL_PARAMS_NAMED, 'visitrole');
    $params += [
        'contextid' => $context->id,
        'courseid' => $courseid,
        'limit' => $now - ($days + 1) * DAYSECS,
    ];

    $sql = "SELECT COUNT(DISTINCT ra.userid) AS users,
                   COUNT(DISTINCT CASE WHEN ula.timeaccess > :limit THEN ra.userid END) AS visitors
              FROM {role_assignments} ra
              JOIN {user} u ON u.id = ra.userid AND u.deleted = 0
         LEFT JOIN {user_lastaccess} ula ON ula.userid = ra.userid AND ula.courseid = :courseid
             WHERE ra.contextid = :contextid
               AND ra.roleid $insql";
    $counts = $DB->get_record_sql($sql, $params);

    return (object)['users' => (int)$counts->users, 'visitors' => (int)$counts->visitors];
}
