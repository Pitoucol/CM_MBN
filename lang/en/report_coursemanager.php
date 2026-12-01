<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Course Manager plugin strings.
 *
 * @package     report_coursemanager
 * @copyright   2022 Olivier VALENTIN
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Course manager';
$string['title'] = 'Course Manager for teachers';

// Settings page.
$string['configtitle'] = 'Course Manager settings';
$string['category_bin'] = 'Category for bin';
$string['teacherroledashboard'] = 'Teacher role in courses';
$string['teacherroledashboard_desc'] = 'Defines teacher role that can display course list in Course Manager dashboard. Default role is Moodle teacher.';
$string['otherteacherroledashboard'] = 'Other teaching roles';
$string['otherteacherroledashboard_desc'] = 'Defines other teacher roles to be considered in the dashboard teacher account and teacher visits to a course, such as non-editing teachers.';
$string['studentrolereport'] = 'Student role in courses';
$string['studentrolereport_desc'] = 'Defines student role for reports calculation. Default role is Moodle student.';
$string['category_bin_desc'] = 'If teacher deletes a course through dashboard, it is moved to this category before real deletion by admin.';
$string['total_filesize_threshold'] = 'Max course size (MB)';
$string['total_filesize_threshold_desc'] = 'If total files size exceeds this limit, a report will be calculated for concerned courses.';
$string['coursesize_threshold_desc'] = 'If the course size (files of the course without the course backups) exceeds this limit, a report will be calculated for concerned courses.';
$string['unique_filesize_threshold'] = 'Max file size (MB)';
$string['unique_filesize_threshold_desc'] = 'If a file size exceeds this limit, it will be displayed in the list of heavy files in total course files report.';
$string['last_access_teacher'] = 'Limit for last teacher access (in days)';
$string['last_access_teacher_desc'] = 'Number of days since teacher didn\'t visit a course';
$string['last_access_student'] = 'Limit for last student access (in days)';
$string['last_access_student_desc'] = 'mber of days since student didn\'t visit a course';
$string['delete_period'] = 'Time indication for course deletion';
$string['delete_period_desc'] = 'This information gives an approximative period for course deletion from bin category.
 You can write something like "in the beginning of july" or "at the end of the year". This information will be displayed in the mail when teacher deletes a course and in course deletion page.';
$string['delete_send_mail'] = 'Roles to prevent when deleting a course';
$string['delete_send_mail_desc'] = 'Select the role(s) that will be notified by email when a course is deleted';
$string['show_report_in_course'] = 'Report display in course';
$string['show_report_in_course_desc'] = 'Defines place in course where reports are displayed';
$string['show_report_in_course_choices_none'] = 'Do not display reports in course';
$string['show_report_in_course_choices_collapse'] = 'Scrolling menu under course admin menu';
$string['show_report_in_course_choices_popover'] = 'Icons next to course title';
$string['enablemailing'] = 'Activate reports mailing';
$string['enablemailing_desc'] = 'If checked, activates automated task for reports mailing. Default periodicity is every 30 days.';
$string['enablemailing_desc_fortnightly'] = 'If checked, sends the course reports to each teacher. By default, the mailing is sent on the 1st and the 15th of each month. This can be changed in the scheduled tasks.';
$string['enablecoursecontenttask'] = 'Activate empty or heavy courses reports';
$string['enablecoursecontenttask_desc'] = 'If checked, activates automated task to detect heavy courses or courses without contents.';
$string['enableteacherstask'] = 'Activate reports concerning teachers visits and enrolments';
$string['enableteacherstask_desc'] = 'If checked, activates automated task to detect courses without teachers or without recent teachers visits.';
$string['enablestudentstask'] = 'Activate reports concerning students visits and enrolments';
$string['enablestudentstask_desc'] = 'If checked, activates automated task to detect courses without students or without recent students visits.';
$string['enableorphanstask'] = 'Activate orphaned submissions report';
$string['enableorphanstask_desc'] = 'If checked, activates automated task to detect assignments with orphaned files.';
$string['mailingtitle_setting'] = 'Subject of the email';
$string['mailingtitle_setting_desc'] = 'Subject line for the mailing sent to teachers.';
$string['mailingintro_setting'] = 'Email content';
$string['mailingintro_setting_desc'] = 'Introduction of the report mailing.<br>
You can use the following variables :<br>
%userfirstname% : User\'s first name<br>
%userlastname% : User\'s last name<br>
%coursemanagerlink% : Course Manager\'s link';
$string['mailingoutro_setting'] = 'Email outro';
$string['mailingoutro_setting_desc'] = 'End of content of the report mailing.';
$string['navbarlink'] = 'Add direct link to Dashboard in navbar';
$string['navbarlink_desc'] = 'If checked, adds an icon in navbar next to notifications.';
$string['enablecolumncohorts'] = 'Show Cohorts column';
$string['enablecolumncohorts_desc'] = 'If checked, shows column containing number of cohorts enrolled in course.';
$string['enablecolumnstudents'] = 'Show Students column';
$string['enablecolumnstudents_desc'] = 'If checked, shows column containing number of students enrolled in course.';
$string['enablecolumnteachers'] = 'Show Teachers column';
$string['enablecolumnteachers_desc'] = 'If checked, shows column containing number of teachers enrolled in course.';
$string['enablecolumncoursesize'] = 'Show Course size column';
$string['enablecolumndisksize'] = 'Show Disk size column';
$string['enablecolumncoursesize_desc'] = 'If checked, shows column containing total filsize for course.';
$string['enablecolumndisksize_desc'] = 'If checked, shows the column with the disk space used by the files of the course, backups and recycle bin included.';
$string['enablecolumncourseweight'] = 'Show Course size column';
$string['enablecolumncourseweight_desc'] = 'If checked, shows the column with the size of the course: disk size without the course backups.';
$string['configmenuactions'] = 'Actions Menu';
$string['configmenuactions_desc'] = 'Select actions that will be displayed in dashboard actions menu.';
$string['enableactioncoursefiles'] = 'Link to course files page';
$string['enableactionreset'] = 'Link to simplified course reset';
$string['enableactioncohorts'] = 'Link to cohorts unenrolling';
$string['enableactionparams'] = 'Link to course settings';
$string['enablecolumncomparison'] = 'Show comparison colmun';
$string['enablecolumncomparison_desc'] = 'If checked, shows column where each course size is compared to other courses. You can choose between median or average comparison.';
$string['aggregationchoice'] = 'Choose aggregation for course size comparison';
$string['aggregationchoice_desc'] = 'If course size comparison is enabled, it can be based on average or median aggregation.';
$string['aggregationaverage'] = 'average';
$string['aggregationmedian'] = 'median';
$string['aggregationboth'] = 'both average and median';

// Headings for settings page.
$string['reportssettingsheading'] = 'Settings for reports calculation';
$string['trashsettingsheading'] = 'Settings for trash category and courses deletion';
$string['reportsheading'] = 'Reports';
$string['mailingheading'] = 'Teachers mailing';
$string['dashboardsettingsheading'] = 'Dashboard settings: "Course reports" tab';
$string['exportssettingsheading'] = 'Dashboard settings: "Downloads and exports" tab';

// Banner for courses in category bin.
$string['trash'] = 'This course is in the category for deleted courses.';

// Dashboard.
$string['table_course_name'] = 'Course name';
$string['table_course_state'] = 'Visibility';
$string['table_files_weight'] = 'Total files size';
$string['table_disk_size'] = 'Disk size';
$string['table_disk_size_help'] = 'Disk space used by all the files of the course and of its activities, participants data, <b>course backups</b> and files in the recycle bin included, each file counted once. The thermometer colour compares this size with the maximum course size; the heavy course alert uses the course size, without the backups.';
$string['table_course_weight'] = 'Course size';
$string['table_course_weight_help'] = 'Size of the files of the course and of its activities, participants data included, <b>without the course backups</b>. Files in the recycle bin are included.';
$string['table_mbz_size'] = 'MBZ size';
$string['table_mbz_size_help'] = 'Approximate size of a backup of this course (.mbz file) <b>without user data</b>, before compression. Assign submissions, forum posts and other participants data are not counted, nor course backups and recycle bin.';
$string['table_size_comparison_median'] = 'Comparison - Median course size';
$string['table_size_comparison_average'] = 'Comparison - Average course size';
$string['table_enrolled_cohorts'] = 'Cohorts';
$string['table_enrolled_students'] = 'Students';
$string['table_enrolled_teachers'] = 'Teachers';
$string['table_recommendation'] = 'Reports';
$string['table_actions'] = 'Actions';
$string['empty_settings'] = 'Some settings are missing for this plugin ; please contact your Moodle admin';
$string['weight_not_calculated'] = 'Filesize not yet calculated';
$string['head_median'] = 'Comparison with median course size';
$string['head_median_help'] = "This column compares each course size with calculated median course size :
<ul>
<li><i class='fa fa-arrow-circle-down text-success'></i> indicates this course size is higher than median ;</li>
<li><i class='fa fa-arrow-circle-up text-danger'></i> indicates this course size is lower than median ;</li>
<li><i class='fa fa-question-circle text-info'></i> indicates this course size is null or not calculated yet.</li>
</ul>";
$string['head_average'] = 'Comparison with average course size';
$string['head_average_help'] = "This column compares each course size with calculated average course size :
<ul>
<li><i class='fa fa-arrow-circle-down text-success'></i> indicates this course size is higher than average ;</li>
<li><i class='fa fa-arrow-circle-up text-danger'></i> indicates this course size is lower than average ;</li>
<li><i class='fa fa-question-circle text-info'></i> indicates this course size is null or not calculated yet.</li>
</ul>";

// Actions.
$string['menudeletecourse'] = 'Delete course';
$string['menucoursefilesinfo'] = 'See files in course';
$string['menureset'] = 'Reset course';
$string['menuenrolcohorts'] = 'Add cohorts';
$string['menuunenrolcohorts'] = 'Bulk unenroll cohorts';
$string['menucourseparameters'] = 'Course settings';
$string['menurestorecourse'] = 'Restore course';

// Alerts and reports on dashboard.
$string['course_state_visible'] = 'Visible';
$string['course_state_hidden'] = 'Hidden';
$string['course_state_trash'] = 'To delete';
$string['see_advices'] = 'Reports summary';
$string['advices_for_course'] = 'recommendations ';
$string['total_filesize_alert'] = '<b>This course is heavy.</b><br />See <a href="course_files.php?courseid={$a->courseid}">course files report</a> to see heaviest files.';
$string['empty_course_alert'] = '<b>Empty course.</b>This course only contains native forum. If no content will be added, think about deleting this course.';
$string['last_access_multiple_teacher_alert'] = '<b>No teacher visit since {$a->limit_visit} months.</b><br />No teacher has visited this course for a long time. If no teacher uses it, think about deleting it !';
$string['last_access_unique_teacher_alert'] = '<b>You didn\' visit this course since {$a->limit_visit} months.</b><br />You are the only teacher in this course. If you don\'t use it anymore, think about deleting it.';
$string['last_access_student_alert'] = '<b>No student visit since {$a->limit_visit} months.</b><br />No students have visited this course since a long time. If necessary, delete it.';
$string['empty_student_alert'] = '<b>No student enrolled</b><br />There are no users enrolled as student in this course. If it isn\'t used anymore, consider deleting it!';
$string['orphan_submissions_alert'] = '<b>Orphan submissions</b><br />This course contains {$a->assigns} assignments containing {$a->filescount} files submitted by now unenrolled students. Those files represent {$a->filesize} Mo. Please remind to reset or delete these activities.';
$string['no_advices'] = '<b>No specific reports.</b><br />Congratulations, this course seems ok !';
$string['no_course_to_show'] = '<h2>No courses</h2>You are not enrolled in courses with a teacher role.';
$string['closereportmodal'] = 'Close window';

// Page for course deletion.
$string['title_move_confirm'] = 'Course deletion';
$string['move_confirm'] = '
<div class="alert alert-danger"><h5>read carefully before deleting</h5></div>
<p><b>This page allows you to put in trash a course you don\'t use anymore.</b><br/>If confirmed, this course will be moved to a specific category and hidden to students. It will be then deleted by Moodle admin <b>{$a->delete_period}</b>.</p>
<p> Before deletion, you still can access this course, or restore it if needed. Use course restore action in Course Manager dashboard.</p>
<p> Before deletion, consider making a backup of important files or questions bank. Those data can\'t be retrieved after complete deletion.';
$string['delete_several_teachers'] = '<h4><i class="fa fa-exclamation-triangle"></i> WARNING : THERE ARE MULTIPLE TEACHERS IN THIS COURSE !</h4>
If these teachers are not informed, please do it now.<br/>Course deletion will send an <b>automatic mail alert for every teacher in this course</b> to warn them.<br /><br />
<h5>Other teachers in this course :</h5>';
$string['delete_wish'] = 'What do you want to do ?';
$string['button_move_confirm'] = 'Confirm deletion';
$string['button_save_questionbank'] = 'Backup questions bank';
$string['button_save_course'] = 'Backup course';
$string['mail_subject_delete'] = 'Course deleted - {$a->course}';
$string['mail_message_delete_oneteacher'] = 'Hello,<br />
Course {$a->course} has been moved to the trash category before complete deletion in {$a->delete_period}. Before this,
you still can access this course if you wish to retrieve data.<br />
If you want to restore this course, move it out of bin category in Course Manager dashboard.';
$string['mail_message_delete_main_teacher'] = 'hello,<br />
Course {$a->course} has been moved to the trash category before complete deletion in {$a->delete_period}. Before this, you still can access this course if you wish to retrieve data.<br />
If you want to restore this course, move it out of bin category in Course Manager dashboard.
NOTE : {$a->count_teacher} other teachers were enrolled. A mail was sent to warn them you have deleted this course. As they are teachers too, they can restore it or recover data if needed.';
$string['mail_message_delete_other_teacher'] = 'Hello,<br />
Course {$a->course}, has been moved to the trash category by {$a->deleter}, before complete deletion in {$a->delete_period}. Before this, you still can access this course if you wish to retrieve data.<br />
If you want to restore this course, move it out of bin category in Course Manager dashboard.<br />';
$string['delete_already_moved'] = 'This course is already in the bin category.';

// Page - Course restore.
$string['title_restore_confirm'] = 'Restore course';
$string['restore_confirm'] = '<p>This page will take a course out of bin category and restore it in another category.</p>
<p class="alert alert-info"><i class="fa fa-info-circle"></i> NOTE : don\'t restore this course in  <b>"{$a->trash_category}"</b> : this category is reserved for courses to be deleted in <b>{$a->delete_period}</b>.</p>';
$string['button_restore_confirm'] = 'Confirm course restore';
$string['restore_already_moved'] = 'This course is not in the bin category!';
$string['trash_notset'] = 'The trash category is not set. An administrator of the site must set it in the settings of the Course Manager plugin.';
$string['trash_norights'] = 'You do not have the right to move this course to the trash category. Please contact a manager of the site.';
$string['trash_rights_info'] = 'Rights needed for the trash';
$string['trash_rights_info_desc'] = '<p>Moving a course to the trash only needs the right to edit the course (moodle/course:update), as in the original plugin: teachers can move their courses to the trash, provided that the trash category is set.</p>
<p>Restoring a course from the trash is a change of category: Course Manager uses the native rights of Moodle. With the default roles, a teacher does not have them, and the action "Restore course" is not shown in the dashboard. To allow teachers to restore their courses:</p>
<ul>
<li>give the capability <b>moodle/course:changecategory</b> to the teacher role (Site administration > Users > Permissions > Define roles);</li>
<li>give the capability <b>moodle/course:create</b> in the destination category.</li>
</ul>';
$string['restore_norights'] = 'You do not have the right to move this course to another category. Please contact a manager of the site to restore it.';
$string['error_category'] = 'Wrong category selected';
$string['orphans_invalidassign'] = 'This assignment is not in the list of assignments with orphaned submissions.';
$string['noteachers_invalidcourse'] = 'This course is not in the list of courses without teachers.';
$string['noteachers_notrash'] = 'The trash category is not set in the settings of the plugin.';
$string['select_restore_category'] = 'Choose category to move course';

// Page - Files information.
$string['coursesize'] = 'Course size';
$string['totalsize'] = 'Total files size : ';
$string['totalsize_disk'] = 'Total files size (on disk, user data included) : ';
$string['watchedfilessize'] = 'Total size for most watched files : ';
$string['watchedfilessizedetails'] = 'These files come from most used activities : Assign, Resource, Forum, Folder and Label.';
$string['plugin'] = 'Activity type';
$string['size'] = 'Size in MB';
$string['comment'] = 'Recommandations';
$string['number_of_files'] = 'Number of files';
$string['warn_heavy_assign'] = 'These assignments represent a heavy files size :';
$string['warn_heavy_assign_help'] = '<b>Watch out for these assignments</b> and consider resetting or deleting them when they won\'t be used anymore.';
$string['empty_files_course'] = 'This course seems to contain no files yet.';
$string['warn_big_files'] = 'These files have an <b>important weight</b> :';
$string['warn_big_files_help'] = 'If a file size is important, consider :
<ul>
<li>zipping it ;</li>
<li>if it contains pictures, try to decrease their resolutions ;</li>
<li>use an external repository if you can.</li>
<li></li>
</ul>';
$string['warn_videos'] = 'Those files are <b>videos</b>, consider move it :';
$string['warn_videos_help'] = 'Videos can be very heavy. If you can, please upload them on a specific service for videos (WebTV, YouTube...).';
$string['warn_orphans'] = 'These assignments contain <b>orphan submissions</b> :';
$string['warn_orphans_help'] = '<p>Files submitted bu unenrolled students are still here.</p>
<p>Please consider : <ul>
<li>deleting assignments with orphan submissions ;</li>
<li>resetting activities or the whole course.</li></ul></p>';
$string['global_chart'] = 'Distribution of file weights by activities';
$string['warn_recyclebin'] = '<p class="alert alert-info"><i class="fa fa-info-circle"></i> <b>Notice that</b> recycle bin is activated on Moodle. Deleted files
 will be included in this chart as long as teacher doesn\'t empty trash.</p>';

// Page for global reset.
$string['reset_info'] = '<p class="alert alert-success"><i class="fa fa-info-circle"></i> Reset function can delete students personal data in your course.
 <b>It does not delete your files or activities</b></p>
<p>using this course reset will delete :<ul>
<li><b>completion data</b> ;</li>
<li><b>grades in gradebook</b> ;</li>
<li><b>groups and groupings</b> ;</li>
<li><b>submissions in Assign activities</b> ;</li>
<li><b>forum messages</b> ;</li>
<li><b>quiz attempts</b> ;</li>
<li><b>enrolled cohorts</b> (<span class="text-danger"><b>WARNING</b> : this function can take a long time if there are many students !).</span></li></ul></p>
<p>No other data will be deleted.</p>
<p>If you wish to reset other activities, please use <a href="/course/view.php?id="><b>reset function in your course</b></a>.<br /></p>
<h5 class="alert alert-primary"><i class="fa fa-question-circle-o"></i> <b>What do you want to do ?</b></h5>
';
$string['reset_result'] = '<p><b>Course has been reset.</b></p>
<p><b>Reminder</b> : no files or activities have been deleted. If you want to reset all or other activities, please use reset function in course.</p>';
$string['resetcoursescheduled'] = 'Your reset request has been registered for this course and will be executed automatically soon.';

// Page of bulk unenroll cohorts.
$string['title_delete_cohort_confirm'] = 'Unenroll cohorts';
$string['delete_cohort_confirm'] = 'This function will unenroll all cohorts in your course.<br />
Please note that unenrolling cohorts will make data such as forum messages disappear, <b>but not quiz attempts or assignment submissions</b>.
 Please consider using reset function to delete personal data.
<p class="alert alert-primary"><i class="fa fa-question-circle-o"></i> <b>WARNING :</b> depending on number of cohorts to be unenrolled, this process may take time.</p>
';
$string['button_delete_cohort_confirm'] = 'Unenroll cohorts';
$string['no_cohort'] = '<p class="alert alert-info">No cohort enrolled in this course !</p>';
$string['deletecohortsscheduled'] = 'Your request to unenrol the cohorts has been registered for this course and will be executed automatically soon.';

// Admin dashboard page.
$string['admin_course_managerinfo'] = '<p>This page gives access to tool for Moodle Admin. For Course Manager settings, please go to Plugins > Reports > Course Manager.</p>';
$string['table_tool_name'] = '<p>Tool</p>';
$string['table_tool_description'] = '<p>Description</p>';

// Admin page for orphan submissions.
$string['title_admin_orphan_submissions'] = '<b>Manage orphan submissions</b>';
$string['table_assign_name'] = 'Assign name';
$string['table_files_count'] = 'Number of hidden files';
$string['table_last_submission'] = 'Last assignment submission date';
$string['admin_orphan_submissions_info'] = '<p>Orphan submissions are files submitted by students which are no longer enrolled in course.
 <b>Those files are invisible to teachers, and can be seen only by re-enrolling students.</b> If assignments are used every year without being reset, those hidden files
 can represent an important weight in Moodle.<br />
 This tool can delete these hidden files <b>without deleting files submitted by students which are still enrolled in course.<b></p>';
$string['deleteorphansubmissionsconfirm'] = 'Do you want to delete orphan submissions in this assign ? This action is irreversible.';
$string['noassign'] = 'There are no assign on this Moodle instance.';
$string['deleteorphans'] = 'Delete orphan submissions';
$string['assignwithgroups'] = 'This assign is set with group mode and cannot be reset from Course Manager ';

// Admin page for files distribution in files table.
$string['title_admin_files_distribution'] = '<b>Files distribution by component</b>';
$string['admin_files_distribution_info'] = '<p>This tool gives a report of the different components in file storage, and total size for each one.</p>';
$string['filesdistributiontablecomponent'] = 'Component';
$string['filesdistributiontotalweight'] = 'Total files size in MB';
$string['filesdistributiontotalfiles'] = 'Number of files';

// Admin page for courses without teachers.
$string['title_admin_no_teacher_courses'] = '<b>Manage courses without teachers</b>';
$string['admin_no_teacher_courses_info'] = '<p>This tool lists all courses where no user is enrolled as teacher, and possibly move them to the bin category if needed.</p>';
$string['adminnoteachercoursesnote'] = '<ul><li>Information concerning course weight and number of activities are not calculated in real time.</li>
<li>Information concerning last teacher log are based on the edulevel field in the logstore database. Modified permissions can distort this result.</li></ul>';
$string['adminnoteachercoursesweight'] = '<ul class="alert alert-warning">The task for weight calculation is activated. Courses for which  weight has not been calculated yet will not appear in this list. If necessary, launch task manually or wait for next cron run.';
$string['tablecountenrolledstudents'] = 'Students';
$string['tablelastaccess'] = 'Last access in course';
$string['tablehascontents'] = 'Number of contents';
$string['tablecourseweight'] = 'Course weight';
$string['tablecountmodules'] = 'Numlber of activities';
$string['tablelastteacherlog'] = 'Last teacher log';
$string['tablelastteacher'] = 'Last active teacher';
$string['deletecoursewithoutteachersconfirm'] = 'Do you want to move this course to the bin category ?';
$string['emptytablenoteacherincourses'] = 'No result : all courses have a teacher';

// Admin page for statistics.
$string['title_admin_stats'] = '<b>Statistics</b>';
$string['admin_stats_info'] = '<p>This page shows statistics most based on reports produced by Course Manager plugins. It also offers statistics on several aspects regarding Course Manager features, such as courses without teachers or courses in trash category.</p>';
$string['stats_title_courses'] = 'Courses Statistics';
$string['stats_count_courses'] = 'Courses count';
$string['stats_count_courses_desc'] = 'Number of courses on Moodle instance.';
$string['stats_count_courses_trash'] = 'Courses in trash';
$string['stats_count_courses_trash_desc'] = 'Count courses in Course Manager trash category.';
$string['stats_weight_courses_trash'] = 'Total Trash weight';
$string['stats_weight_courses_trash_desc'] = 'Total activities files size from courses in Course Manager trash.';
$string['stats_title_contents'] = 'Courses contents and weights';
$string['stats_heavy_courses'] = 'Heavy courses';
$string['stats_heavy_courses_desc'] = 'Courses weighing more than {$a->totalfilesizethreshold} MB (threshold defined in Course Manager settings).';
$string['stats_empty_courses'] = 'Empty courses';
$string['stats_empty_courses_desc'] = 'Number of courses having only native Forum for activity.';
$string['stats_files_orphan_submissions'] = 'Total of orphan submissions files';
$string['stats_files_orphan_submissions_desc'] = 'Number of files considered as submissions belonging to unenrolled users.';
$string['stats_weight_courses_orphan_submissions'] = 'Weight for orphan submissions';
$string['stats_weight_courses_orphan_submissions_desc'] = 'Total filesize for orphan submissions';
$string['stats_heaviest_course'] = 'Heaviest course';
$string['stats_heaviest_course_desc'] = 'Heaviest course on Moodle instance, according to Course Manager reports.';
$string['stats_title_enrolls_visits'] = 'Courses enrollment and visits';
$string['stats_count_courses_without_teachers'] = 'Courses without teachers';
$string['stats_count_courses_without_teachers_desc'] = 'Number of courses without any users enrolled as teacher.';
$string['stats_count_courses_without_visit_teachers'] = 'Courses without teachers visits ';
$string['stats_count_courses_without_visit_teachers_desc'] = 'Number of courses without any teacher visit since {$a->lastaccessteacher} days.';
$string['stats_count_courses_without_students'] = 'Courses without students';
$string['stats_count_courses_without_students_desc'] = 'Number of courses without any users enrolled as students.';
$string['stats_count_courses_without_visit_students'] = 'Courses without students visits ';
$string['stats_count_courses_without_visit_students_desc'] = 'Number of courses without any student visit since {$a->lastaccessstudent} days.';

// Confirmation alert on dashboard.
$string['confirm_cohort_unenrolled_title'] = 'Cohorts deleted';
$string['confirm_cohort_unenrolled_message'] = 'All cohorts have been unenrolled from course.';
$string['confirm_course_deleted_title'] = 'Course deleted';
$string['confirm_course_deleted_message'] = 'Course has been moved to the trash category and will be later deleted by admin ';
$string['confirm_course_restored_title'] = 'Course restored';
$string['confirm_course_restored_message'] = 'Course has been moved out of bin category. Note that a restored course in still hidden for students, consider changing settings if needed.';

// Events.
$string['course_dashboard_viewed'] = 'Teacher dashboard visited';
$string['event_orphan_submissions_deleted'] = 'Orphan submissions deleted';
$string['course_trash_moved'] = 'Course moved to the bin category';
$string['event_aliases_converted'] = 'File aliases converted';
$string['event_aliases_reverted'] = 'File aliases conversion undone';
$string['event_wiris_converted'] = 'Wiris formulas converted into LaTeX';
$string['event_wiris_reverted'] = 'Wiris formulas conversion undone';
$string['course_files_viewed'] = 'Files report page visited';
$string['course_global_reset'] = 'Course reset with the Course Manager function';
$string['course_cohort_unenrolled'] = 'Cohorts unenrolled';
$string['course_restored'] = 'Course restored out of bin category';

// Other.
$string['capability_problem'] = 'ou do not have permission to view this page.';
$string['unknown'] = 'Unknown';

// Dashboard filters.
$string['text_filter'] = 'Enter a few characters of the course name';
$string['all_courses'] = 'All courses';
$string['no_content'] = 'Empty courses';
$string['no_visit_student'] = 'No student visits';
$string['no_visit_teacher'] = 'No teacher visits';
$string['no_student'] = 'No students enrolled';
$string['heavy_course'] = 'Heavy courses';
$string['orphan_submissions_button'] = 'Orphan submissions';
$string['ok'] = 'No reports';

// Tasks.
$string['runreportstask'] = 'Reports calculation for Course Manager';
$string['mailingtask'] = 'Mailing reports for teachers for Course Manager';
$string['runorphansubmissionstask'] = 'Course Manager report for orphaned submissions';
$string['runcoursecontentreporttask'] = 'Course Manager report for heavy and empty courses';
$string['runstudentvisitreporttask'] = 'Course Manager report for students visits and courses without students';
$string['runteachervisitreporttask'] = 'Course Manager report for teachers visits and courses without teachers';
$string['runcleanreportstask'] = 'Course manager reports cleaner';

// Warning displays in courses.
$string['course_alert_heavy'] = 'Total files size in this course is actually <b>{$a->size}</b>. Consider sorting files or reseting this course.<br /><b>{$a->heavy_link}</b>';
$string['course_alert_heavy_coursesize'] = 'The size of this course (without its backups) is actually <b>{$a->size}</b>. Consider sorting files or reseting this course.<br /><b>{$a->heavy_link}</b>';
$string['course_alert_no_visit_teacher'] = 'No teacher has visited this course since more than {$a->no_teacher_time} days</b>. Please consider deleting this course if it is not used anymore.<br /><b>{$a->delete_link}</b>';
$string['course_alert_no_visit_student'] = 'No student has visited this course since more than {$a->no_teacher_time} days</b>. Please consider deleting this course if it is not used anymore.<br /><b>{$a->delete_link} | {$a->reset_link}</b>';
$string['course_alert_no_student'] = '<b>No student enrolled in this course</b>. Please consider deleting this course if it is not used anymore.<br /><b>{$a->delete_link}</b>';
$string['course_alert_empty'] = 'This course has no content, except possibly the native forum. Please consider deleting this course if it is not used anymore.<br /><b>{$a->delete_link}</b>';
$string['course_alert_orphan_submissions'] = 'This course contains assignments with invisible submissions, uploaded by unenrolled students. Please consider resetting this course if you can.';
$string['more_information'] = 'More information';
$string['text_link_delete'] = 'Delete course';
$string['text_link_reset'] = 'Reset course';
$string['collapse_show_report'] = 'Show report';
$string['warntextcoursetrash'] = 'WARNING : this course is in trash category and will be deleted later. Move it in another category with Course Manager tool if you want to keep it.';
$string['warntextcategorytrash'] = 'WARNING : this category is used by Course Manager as trash. All courses in this category are expected to be deleted at a later date. If you wish to keep your course, please move it in another category.';

// Mailing.
$string['mailingtitle'] = 'Course Manager - Reports for your courses';
$string['mailingintro'] = '<p>Hello %userfirstname%,</p>
<p>Course Manager is a tool report for helping teacher to manage their courses using calculated reports. This mail summarizes these reports, and indicates which courses are concerned by problems.</p>
<p><b>These reports are only intended to attract your attention on certain aspects of managing your courses, and to give keys to good practice in using Moodle</b></p>
<p>For more information, visit your personal <a href="%coursemanagerlink%">Course Manager dashboard</a>';
$string['mailingoutro'] = '<p>For more information about these reports, please contact Moodle admin or Support service.';
$string['mailingddescreportempty'] = 'These courses have no content, except possibly the native Moodle forum.';
$string['mailingddescreportnovisitstudent'] = 'Students have not visited these courses for a long time.';
$string['mailingddescreportnostudent'] = 'There are no students enrolled in these courses.';
$string['mailingddescreportnovisitteacher'] = 'Teachers including you have not visited these courses for a long time';
$string['mailingddescreportheavy'] = 'Total files size in this course seems to be heavy. Click on a course name to see files report.';
$string['mailingddescreportorphansubmissions'] = 'Some assignments in these courses have hidden submissions, uploaded by unenrolled students. These files can represent a heavy weight.';

// Privacy.

// Capabilities.
$string['coursemanager:viewreport'] = 'View reports in course if enabled';
$string['coursemanager:admintools'] = 'Use admin tools in Report section';

// JS translations for datatables.
$string['dt_lengthmenu']   = 'Show _MENU_ entries';
$string['dt_info']         = 'Showing _START_ to _END_ of _TOTAL_';
$string['dt_infoempty']    = 'No results';
$string['dt_infofiltered'] = '(filtered from _MAX_ total)';
$string['dt_zerorecords']  = 'No courses found';
$string['dt_nofilterresult'] = 'No course matches the filter "_FILTER_".';
$string['dt_first']        = '«';
$string['dt_last']         = '»';
$string['dt_next']         = '›';
$string['dt_previous']     = '‹';

// Tab - Downloads and exports.
$string['enabletabexports'] = '"Downloads and exports" tab';
$string['enabletabexports_desc'] = 'Displays a second tab on the teachers dashboard, to launch course backups (.mbz) with the site default backup settings and download them.';
$string['enablecolumnlastbackup'] = 'Last backup column';
$string['enablecolumnlastbackup_desc'] = 'Displays the date of the most recent backup of each course in the "Downloads and exports" tab.';
$string['enablecolumnprogress'] = 'Backup progress column';
$string['enablecolumnprogress_desc'] = 'Displays the progress of the backups in progress of each course in the "Downloads and exports" tab. When the column is hidden, the page is still reloaded when the backups are finished.';
$string['tab_reports'] = 'Course reports';
$string['tab_exports'] = 'Downloads and exports';
$string['table_last_backup'] = 'Last backup';
$string['table_download'] = 'Download';
$string['table_backup_action'] = 'Action';
$string['no_backup'] = 'No backup';
$string['download_backup'] = 'Download';
$string['launch_backup'] = 'Start backup';
$string['backup_in_progress'] = 'Backup in progress…';
$string['backup_launched'] = 'The backup of the course "{$a}" has been started. It runs in background with the site default backup settings: the download link will appear here once the backup is done.';
$string['backup_done'] = 'The backup of the course "{$a}" is done. You can download it from the table below.';
$string['backup_already_pending'] = 'A backup of the course "{$a}" is already in progress.';
$string['course_backup_launched'] = 'Course backup launched';
$string['course_backup_downloaded'] = 'Course backup downloaded';
$string['backup_last_download_date'] = 'Last download: {$a}';
$string['backup_download_privacy_path'] = 'Last download of the course backup';
$string['privacy:metadata:backupdownload'] = 'Last download of the backup of each course from the "Downloads and exports" tab.';
$string['privacy:metadata:backupdownload:userid'] = 'The user who downloaded the backup.';
$string['privacy:metadata:backupdownload:courseid'] = 'The course of the backup.';
$string['privacy:metadata:backupdownload:timedownloaded'] = 'When the backup was downloaded.';
$string['backuperrordelay'] = 'Delay before backup error (minutes)';
$string['backuperrordelay_desc'] = 'In the "Downloads and exports" tab, a backup started and still not done after this delay is shown as a potential error in the backup process, instead of the download link.';
$string['backup_potential_error'] = 'Potential error in the backup process';
$string['backup_error_actions'] = 'What to do?';
$string['relaunch_backup'] = 'Relaunch the backup';
$string['manual_backup'] = 'Switch to manual backup';

// Backup split and backup popup.
$string['backupsplitthreshold'] = 'Maximum size of a backup archive (MB)';
$string['backupsplitthreshold_margin_desc'] = 'In the "Downloads and exports" tab, the backup of a course without user data is split by sections in several archives (part1_, part2_...) so that each archive weighs less than 98 % of this size: the 2 % margin covers the XML files of the backup, which the estimation does not count (245 MB for 250 MB). The whole question bank is in part 1. 0: no split.';
$string['backup_part_prefix'] = 'part{$a}_';
$string['download_part'] = 'Part {$a}';
$string['backup_popup_title'] = 'Backup of "{$a}"';
$string['backup_not_created'] = 'No backup of the course "{$a}" was created: see the details in the window.';
$string['backup_step_size'] = 'Estimated size of the backup (without user data): <b>{$a->size}</b>. Maximum size of an archive: {$a->threshold}.';
$string['backup_step_onearchive'] = 'The course is backed up in one archive.';
$string['backup_step_part'] = 'Part {$a->number} (about {$a->size}) → {$a->file}';
$string['backup_step_questionbank'] = 'Question bank';
$string['backup_step_questionbank_detail'] = 'Question bank: {$a->categories} category(ies), {$a->questions} question(s)';
$string['backup_step_file'] = 'File: {$a}';
$string['backup_step_background'] = 'The backup runs in background with the site default backup settings. The download link will appear in the table once it is done.';
$string['backup_step_done'] = 'The backup is done. You can download it from the table.';
$string['backup_step_restore'] = 'To restore the course: restore part 1 in a new course, then restore the other parts in this course with "Merge the backup into this course".';
$string['backup_error_questionbank_limit'] = 'The question bank with the content common to all parts weighs {$a->size}: an archive must weigh less than {$a->threshold}. No backup was created. Please use the <a href="{$a->link}">manual backup of the whole course</a>.';
$string['backup_error_part'] = 'The backup of part {$a->number} could not be launched ({$a->message}). The backup is incomplete: the parts already launched are marked as failed. Please relaunch the backup, or use the manual backup.';
$string['backup_error_section_limit'] = 'The section "{$a->name}" with the content common to all parts weighs {$a->size}: an archive must weigh less than {$a->threshold}. No backup was created. Please use the <a href="{$a->link}">manual backup of the whole course</a>.';
$string['table_backup_progress'] = 'Progress';
$string['backup_title_estimate'] = 'Estimation';
$string['backup_title_archive'] = 'Archive';
$string['backup_title_split'] = 'Split in {$a} archives';
$string['backup_title_launch'] = 'Launch';
$string['backup_title_restore'] = 'Restore';
$string['backup_title_error'] = 'Backup not possible';

// Backup with one archive per section.
$string['backup_mode_auto'] = 'Restorable archives (automatic split)';
$string['backup_mode_section'] = 'One archive per section';
$string['backup_section_prefix'] = 'section{$a}_';
$string['download_section'] = 'Section {$a}';
$string['backup_title_bysection'] = 'One archive per section: {$a} archive(s)';
$string['backup_step_section_part'] = '{$a->name} (about {$a->size}) → {$a->file}';
$string['backup_step_restore_bysection'] = 'To restore the course: restore the archive of section 0 in a new course, then restore the other archives in this course with "Merge the backup into this course". Sections without activity have no archive.';
$string['backup_error_bysection_limit'] = 'The archive of the section "{$a->name}" would weigh {$a->size}: an archive must weigh less than {$a->threshold}. The automatic backup is not possible because of the size of the backup, and no backup was created. Please make the backup yourself with the <a href="{$a->link}">manual backup of the course</a>.';

// File aliases converted into real files (alias_files.php, "Downloads and exports" tab).
$string['coursemanager:convertaliases'] = 'Convert the file aliases of a course into real files';
$string['table_alias'] = 'Aliases';
$string['table_alias_help'] = 'Files inserted in the course as aliases, which would potentially be removed when the course is restored on another site. Click "Fix" to turn them into real files.';
$string['enablecolumnalias'] = 'File aliases column';
$string['enablecolumnalias_desc'] = 'Displays, as the second column of the "Downloads and exports" tab, the number of file aliases that a backup without user data would lose (counted by the nightly course content task), with a link to the page of the course that converts them into real files.';
$string['aliasmaxrows'] = 'Files listed on the alias page';
$string['aliasmaxrows_desc'] = 'Maximum number of files listed on the alias page of a course. All the aliases are converted anyway.';
$string['alias_notchecked'] = 'Not checked yet';
$string['alias_none'] = 'No alias';
$string['alias_count'] = '{$a} alias(es)';
$string['alias_fix'] = 'Fix';
$string['alias_type_image'] = 'Image';
$string['alias_type_h5p'] = 'H5P';
$string['alias_type_file'] = 'File';
$string['alias_summary_types'] = 'Images: {$a->type_image}, H5P packages: {$a->type_h5p}, other files: {$a->type_file}.';
$string['alias_privacy_path'] = 'File aliases converted into real files';
$string['privacy:metadata:arun'] = 'Conversions of file aliases into real files, with the user who ran them.';
$string['privacy:metadata:arun:courseid'] = 'The course in which the conversion was run.';
$string['privacy:metadata:arun:timecreated'] = 'When the conversion was run.';
$string['privacy:metadata:arun:userid'] = 'The user who ran the conversion.';
$string['alias_area_activity'] = 'Activity instructions';
$string['alias_area_chapter'] = 'Book chapter';
$string['alias_area_content'] = 'Content';
$string['alias_area_entry'] = 'Glossary entry';
$string['alias_area_feedback'] = 'Feedback';
$string['alias_area_instructauthors'] = 'Instructions for submission';
$string['alias_area_instructreviewers'] = 'Instructions for assessment';
$string['alias_area_conclusion'] = 'Conclusion';
$string['alias_area_intro'] = 'Description';
$string['alias_area_introattachment'] = 'Additional files of the activity';
$string['alias_area_legacy'] = 'Legacy course files';
$string['alias_area_overviewfiles'] = 'Course image';
$string['alias_area_page_answers'] = 'Lesson answer';
$string['alias_area_page_contents'] = 'Lesson page';
$string['alias_area_page_responses'] = 'Lesson response';
$string['alias_area_post'] = 'Forum post';
$string['alias_area_summary'] = 'Course summary';
$string['alias_col_aliases'] = 'Files';
$string['alias_col_file'] = 'File';
$string['alias_col_origin'] = 'Origin';
$string['alias_col_scope'] = 'Scope';
$string['alias_col_source'] = 'Source of the alias';
$string['alias_col_state'] = 'After a restore';
$string['alias_col_status'] = 'Status';
$string['alias_col_user'] = 'By';
$string['alias_confirmconvert'] = 'Replace the {$a} aliases that would be lost by real copies of the files? Nothing has to be changed in your texts, and this can be undone from this page.';
$string['alias_confirmconvertall'] = 'Replace all {$a} aliases of this course by real copies of the files? Nothing has to be changed in your texts, and this can be undone from this page.';
$string['alias_confirmundo'] = 'Turn the files converted by this operation back into aliases? Files modified since the conversion are left untouched.';
$string['alias_contextdeleted'] = 'deleted context';
$string['alias_convert_all'] = 'Convert all {$a} aliases';
$string['alias_convert_lost'] = 'Convert the {$a} aliases that would be lost';
$string['alias_converted'] = 'Done: {$a->aliases} alias(es) converted into real files, {$a->failures} failure(s).';
$string['alias_err_notalias'] = 'no longer an alias';
$string['alias_err_unreadable'] = 'content not found in the file storage';
$string['alias_history'] = 'History';
$string['alias_intro'] = '<p>A file inserted as an "alias" (a link to a file stored elsewhere on the site: image, H5P package or any other file) is not copied into the course. When the course (MBZ) is restored on another site, the link is broken and the file is not restored, unless its source file is in the same backup, or in the content bank of the course (H5P).</p><p>This page lists the aliases of the course and replaces them by real copies, at the same place and with the same name. Depending on the case, you can convert only the aliases pointing to resources outside the course, or every alias of the course.</p>';
$string['alias_kind_broken'] = 'Unreadable reference';
$string['alias_kind_external'] = 'External repository: {$a}';
$string['alias_kind_private'] = 'Private files of a user';
$string['alias_menuentry'] = 'Check file aliases (migration)';
$string['alias_missingsource_help'] = '{$a} alias(es) point to a source file that has been deleted. They can still be converted: the copy keeps the last known content.';
$string['alias_morerows'] = '{$a} more file(s) are not displayed. They are converted as well.';
$string['alias_n_aliases'] = '{$a} file(s)';
$string['alias_n_lost'] = '{$a} lost';
$string['alias_noalias'] = 'No alias found in this course: nothing to convert.';
$string['alias_nohistory'] = 'No conversion yet.';
$string['alias_origin_cli'] = 'Command line';
$string['alias_origin_web'] = 'Web';
$string['alias_repo_contentbank'] = 'Content bank';
$string['alias_repo_coursefiles'] = 'Legacy course files';
$string['alias_repo_local'] = 'Server files';
$string['alias_repo_unknown'] = 'unknown repository';
$string['alias_reverted'] = 'Undone';
$string['alias_scope_all'] = 'All aliases';
$string['alias_scope_lost'] = 'Aliases that would be lost';
$string['alias_sourcemissing'] = 'source deleted';
$string['alias_state_lost'] = 'Lost';
$string['alias_state_ok'] = 'Restored';
$string['alias_status_done'] = 'Done';
$string['alias_summary'] = '{$a->total} alias(es) found in this course: {$a->lost} would NOT be restored on another site from a backup (mbz), {$a->internal} would be restored because their source is in this course.';
$string['alias_undo'] = 'Undo';
$string['alias_undone'] = 'Undone: {$a->restored} file(s) turned back into aliases, {$a->conflicts} modified since the conversion (left untouched).';
$string['alias_where_block'] = 'Block';
$string['alias_where_course'] = 'Course (summary, course files)';
$string['alias_where_question'] = 'Question: {$a}';
$string['alias_where_questionother'] = 'Question bank ({$a})';
$string['alias_where_section'] = 'Section: {$a}';
$string['alias_where_unknown'] = 'Unknown location';

// Downloads and exports tab : checks before exporting a course.
$string['destpfpluginsspecs'] = 'Plugins missing on the destination site';
$string['destpfpluginsspecs_desc'] = 'One plugin per line: its frankenstyle name, then "|", then the name shown to teachers. Example:<br><code>block_sharing_cart | Sharing cart</code><br><code>qtype_wq | Wiris questions</code><br>Supported types: activities (<code>mod_</code>), blocks (<code>block_</code>), question types (<code>qtype_</code>) and course formats (<code>format_</code>). When this field is filled, the "Downloads and exports" tab asks teachers to check these plugins and shows the "Potential losses" column.';
$string['destpfpluginsinfo'] = 'Plugins of the destination site';
$string['destpfpluginsinfo_desc'] = 'Declare below the plugins that are not installed on the site where courses will be restored. Each plugin is declared by its <b>frankenstyle name</b>, given on its page of the Moodle plugins directory ("Frankenstyle name", for example <code>block_sharing_cart</code>), followed by the name teachers will understand.';
$string['enablecolumnlostactivities'] = 'Potential losses column';
$string['enablecolumnlostactivities_desc'] = 'Displays, in the "Downloads and exports" tab, the plugins declared as missing on the destination site that each course uses, with their number of uses. Shown only when plugins are declared.';
$string['table_lost_activities'] = 'Potential losses';
$string['table_lost_activities_help'] = 'Activities, blocks, question types or course format of this course that are not available on the destination site, with their number of uses. They will be lost when the backup is restored there.';
$string['lostactivities_count'] = '{$a->name} ({$a->count})';
$string['lostactivities_error'] = 'Invalid lines (expected: frankenstyle name of an activity, block, question type or course format, then "|" and the name shown): {$a}';
$string['lostactivities_errorline'] = 'line {$a->line}: "{$a->text}"';
$string['exports_intro'] = 'This table lets you do some basic checks before exporting your course.';
$string['exports_intro_alias'] = 'The presence of aliases is tested and reported. Correct them by clicking the link, otherwise data may be lost when your mbz is later restored on another site.';
$string['exports_intro_wiris'] = 'If you used mathematical formulas made with Wiris, check your course and convert your formulas into LaTeX, which is interoperable.';
$string['exports_intro_plugins'] = 'Check the activities that may not be available on the destination site.';

// Wiris formulas converted into LaTeX (wiris_files.php, "Downloads and exports" tab).
$string['coursemanager:convertwiris'] = 'Convert the Wiris formulas of a course into LaTeX';
$string['table_wiris'] = 'Wiris';
$string['table_wiris_status'] = 'Wiris';
$string['table_wiris_status_help'] = 'Result of the last check of the Wiris page of the course. Green tick: no Wiris formula is left (already converted into LaTeX, or none). Red cross: Wiris formulas are left to convert. The date is the date of the last check: contents added since then are not taken into account. "Check" or "Check again" opens the Wiris page of the course, which checks the course and updates this column.';
$string['wiris_checked_on'] = 'Checked on {$a}';
$string['wiris_recheck'] = 'Check again';
$string['wiris_status_ok'] = 'No Wiris formula left';
$string['wiris_status_todo'] = 'Wiris formulas to convert';
$string['enablecolumnwiris'] = 'Wiris column';
$string['enablecolumnwiris_desc'] = 'Displays, in the "Downloads and exports" tab, a link to the page of each course that checks its Wiris formulas and converts them into LaTeX. Nothing is checked when the tab is displayed.';
$string['wirismaxrows'] = 'Formulas listed on the Wiris page';
$string['wirismaxrows_desc'] = 'Maximum number of formulas listed on the Wiris page of a course. All the formulas are converted anyway.';
$string['wiris_check'] = 'Check';
$string['wiris_privacy_path'] = 'Wiris formulas converted into LaTeX';
$string['privacy:metadata:wrun'] = 'Conversions of Wiris formulas into LaTeX, with the user who ran them.';
$string['privacy:metadata:wrun:courseid'] = 'The course in which the conversion was run (0 for question banks outside courses).';
$string['privacy:metadata:wrun:timecreated'] = 'When the conversion was run.';
$string['privacy:metadata:wrun:userid'] = 'The user who ran the conversion.';
$string['privacy:metadata:wlog'] = 'Copies of the texts modified by the conversions of Wiris formulas, kept to undo a conversion. They may be texts written by other users, for example students (forum posts, online submissions, feedback comments, glossary entries).';
$string['privacy:metadata:wlog:tablename'] = 'The table of the modified text.';
$string['privacy:metadata:wlog:recordid'] = 'The record of the modified text.';
$string['privacy:metadata:wlog:oldvalue'] = 'The text before the conversion.';
$string['privacy:metadata:wlog:newvalue'] = 'The text after the conversion.';
$string['wiris_after'] = 'After (LaTeX, displayed by MathJax)';
$string['wiris_before'] = 'Before (Wiris)';
$string['wiris_category_unknown'] = 'Unknown category';
$string['wiris_col_formulas'] = 'Formulas';
$string['wiris_col_origin'] = 'Origin';
$string['wiris_col_status'] = 'Status';
$string['wiris_col_user'] = 'By';
$string['wiris_confirmconvert'] = 'Convert the {$a} Wiris formulas of this course to LaTeX? The original contents are kept and the conversion can be undone from this page.';
$string['wiris_confirmundo'] = 'Restore the Wiris formulas converted by this run? Contents modified since the conversion will not be touched.';
$string['wiris_convert'] = 'Convert the formulas of this course';
$string['wiris_converted'] = 'Conversion done: {$a->formulas} formula(s) converted in {$a->fields} text(s), {$a->failures} left unchanged.';
$string['wiris_error'] = 'Error';
$string['wiris_f_answertext'] = 'Matching: answer';
$string['wiris_f_assign_activity'] = 'Activity instructions';
$string['wiris_f_assignfeedback_comments_commenttext'] = 'Feedback comment';
$string['wiris_f_assignsubmission_onlinetext_onlinetext'] = 'Student online text';
$string['wiris_f_block_instances_configdata'] = 'Block content';
$string['wiris_f_book_chapters_content'] = 'Chapter';
$string['wiris_f_correctfeedback'] = 'Feedback for any correct response';
$string['wiris_f_course_sections_summary'] = 'Section summary';
$string['wiris_f_course_summary'] = 'Course summary';
$string['wiris_f_feedback_page_after_submit'] = 'Page after submission';
$string['wiris_f_forum_posts_message'] = 'Post';
$string['wiris_f_glossary_entries_definition'] = 'Entry';
$string['wiris_f_graderinfo'] = 'Information for graders';
$string['wiris_f_incorrectfeedback'] = 'Feedback for any incorrect response';
$string['wiris_f_intro'] = 'Description';
$string['wiris_f_label_intro'] = 'Text';
$string['wiris_f_lesson_answers_answer'] = 'Lesson answer';
$string['wiris_f_lesson_answers_response'] = 'Response to the answer';
$string['wiris_f_lesson_pages_contents'] = 'Lesson page';
$string['wiris_f_page_content'] = 'Page content';
$string['wiris_f_partiallycorrectfeedback'] = 'Feedback for any partially correct response';
$string['wiris_f_question_answers_answer'] = 'Answer';
$string['wiris_f_question_answers_feedback'] = 'Answer feedback';
$string['wiris_f_question_generalfeedback'] = 'General feedback';
$string['wiris_f_question_hints_hint'] = 'Hint';
$string['wiris_f_question_questiontext'] = 'Question text';
$string['wiris_f_question_sub'] = 'Sub-question (Cloze)';
$string['wiris_f_questiontext'] = 'Matching: item';
$string['wiris_f_quiz_feedback_feedbacktext'] = 'Quiz overall feedback';
$string['wiris_f_responsetemplate'] = 'Response template';
$string['wiris_f_specificfeedback'] = 'Specific feedback';
$string['wiris_f_workshop_conclusion'] = 'Conclusion';
$string['wiris_f_workshop_instructauthors'] = 'Instructions for submission';
$string['wiris_f_workshop_instructreviewers'] = 'Instructions for assessment';
$string['wiris_failures'] = 'Formulas that could not be converted';
$string['wiris_failures_help'] = 'Some formulas could not be converted (red rows, damaged Wiris code). They are left as they are: re-type them with the equation editor before Wiris is uninstalled.';
$string['wiris_field'] = 'Field';
$string['wiris_fromannotation'] = 'LaTeX typed by the teacher';
$string['wiris_history'] = 'Previous conversions';
$string['wiris_intro'] = 'This tool rewrites the formulas entered with Wiris/MathType in this course as LaTeX, displayed by MathJax and editable with Moodle\'s equation editor. It processes the course summary and sections, the activities (descriptions, pages, books, lessons, glossaries, forums, assignments, quiz feedback), HTML blocks and the question banks of the course. Check the preview below, then run the conversion. It can be undone.';
$string['wiris_location'] = 'Location';
$string['wiris_mathjaxdisabled'] = 'The MathJax filter is not enabled on this site: converted formulas will be displayed as raw LaTeX until an administrator enables it (Site administration > Plugins > Filters > Manage filters).';
$string['wiris_menuentry'] = 'Convert Wiris formulas';
$string['wiris_moreformulas'] = '… and {$a} more formula(s) not shown.';
$string['wiris_n_formulas'] = '{$a} formula(s)';
$string['wiris_n_questions'] = '{$a} question(s)';
$string['wiris_n_questions_formulas'] = '{$a->questions} question(s), {$a->formulas} formula(s)';
$string['wiris_n_toretype'] = '{$a} to re-type';
$string['wiris_nochange'] = 'No Wiris formula found in this course.';
$string['wiris_nohistory'] = 'No conversion has been run in this course yet.';
$string['wiris_none'] = 'No Wiris formula in this part.';
$string['wiris_notused'] = 'Not used in any quiz of the course';
$string['wiris_notused_details'] = 'Formulas of the questions that are not used in any quiz of the course (or only as random questions):';
$string['wiris_origin_cli'] = 'Administrator (command line)';
$string['wiris_origin_web'] = 'Course page';
$string['wiris_part_bank'] = 'Question bank';
$string['wiris_part_bank_help'] = 'All the questions of the course and quiz banks containing formulas, by category, with the quizzes using them. Formulas of questions already detailed in part 2 are not repeated.';
$string['wiris_part_content'] = 'Course content';
$string['wiris_part_content_help'] = 'Formulas of sections, text and media areas, resources and activities (questions excluded), by section and activity.';
$string['wiris_part_quizzes'] = 'Quiz questions';
$string['wiris_part_quizzes_help'] = 'Questions used in the quizzes of the course, by section and quiz. A question used in several quizzes is listed under each of them. Random questions only appear in part 3.';
$string['wiris_preview'] = 'Preview';
$string['wiris_reverted'] = 'Undone';
$string['wiris_section_blocks'] = 'HTML blocks';
$string['wiris_section_course'] = 'Course presentation';
$string['wiris_section_other'] = 'Other contents';
$string['wiris_status_done'] = 'Done';
$string['wiris_summary'] = '{$a->formulas} formula(s) can be converted in {$a->fields} text(s) ({$a->annotations} from LaTeX typed by the teacher). {$a->failures} formula(s) cannot be converted automatically.';
$string['wiris_toretype'] = 'To re-type';
$string['wiris_undo'] = 'Undo';
$string['wiris_undone'] = 'Undo done: {$a->restored} text(s) restored. {$a->conflicts} text(s) modified since the conversion were left untouched.';
$string['wiris_usedin'] = 'Used in';
$string['wiris_version_n'] = 'version {$a}';
$string['wiris_where_block'] = 'HTML block';
$string['wiris_where_course'] = 'Course summary';
$string['wiris_where_question'] = 'Question #{$a}';
$string['wiris_where_section'] = 'Section: {$a}';

// Downloads and exports tab : backup process marked done.
$string['coursemanager:markexportdone'] = 'Mark the backup process of a course as done';
$string['table_backup_done'] = 'Backup done';
$string['table_backup_done_help'] = 'Tick this box when you have downloaded the backup of the course and checked it: the backup process of the course is then done. The state is shared by all the teachers of the course. It is cleared when a new backup is launched.';
$string['backup_filter_done'] = 'Done';
$string['backup_filter_todo'] = 'Not done';
$string['backup_done_privacy_path'] = 'Backup process marked done';
$string['privacy:metadata:backupdone'] = 'State of the backup process of each course, set in the "Downloads and exports" tab.';
$string['privacy:metadata:backupdone:userid'] = 'The ID of the user who last set the state.';
$string['privacy:metadata:backupdone:courseid'] = 'The ID of the course.';
$string['privacy:metadata:backupdone:timemodified'] = 'The time when the state was last set.';

// Export and import of the settings in JSON (cli/config.php).
$string['configjson_categoryambiguous'] = 'Several categories match {$a}: give the id number of the category instead.';
$string['configjson_categoryformat'] = 'The category must be given as {"idnumber": "..."} or {"path": "Category / Subcategory"}.';
$string['configjson_categoryidnotfound'] = 'The category {$a} of this setting does not exist any more on this site.';
$string['configjson_categorynotfound'] = 'Category not found on this site: {$a}';
$string['configjson_cli_aborted'] = 'Errors found: nothing has been written.';
$string['configjson_cli_applied'] = '{$a} setting(s) changed.';
$string['configjson_cli_cannotread'] = 'Cannot read the file {$a}.';
$string['configjson_cli_cannotwrite'] = 'Cannot write the file {$a}.';
$string['configjson_cli_change'] = '{$a->name}: {$a->old} -> {$a->new}';
$string['configjson_cli_dryrun'] = 'Dry run: {$a} setting(s) would be changed, nothing has been written.';
$string['configjson_cli_error'] = 'Error: {$a}';
$string['configjson_cli_exported'] = 'Configuration written to {$a}.';
$string['configjson_cli_fileexists'] = 'The file {$a} already exists: use --force to replace it.';
$string['configjson_cli_help'] = 'Exports or imports the settings of Course Manager in JSON.

Roles are written with their short name, and the trash category with its id number when it has one, otherwise with
its path ("Category / Subcategory"), so that a configuration can be applied to other sites.
An import may contain only some settings: the other settings are not changed. Every value is checked first: if one
is wrong, nothing is written. Each change is recorded in the config changes report.

Options:
-e, --export         Export the configuration (to the standard output, or to --file)
-f, --file=PATH      File to write the export to
    --force          With --file: replace an existing file
-i, --import=PATH    Import the configuration of a JSON file
-n, --dry-run        With --import: show the changes without writing them
-h, --help           Print this help

Exit codes: 0 success, 1 error, 2 wrong options.

Examples:
$ sudo -u www-data php report/coursemanager/cli/config.php --export --file=/tmp/coursemanager.json
$ sudo -u www-data php report/coursemanager/cli/config.php --import=/tmp/fix.json --dry-run
$ sudo -u www-data php report/coursemanager/cli/config.php --import=/tmp/fix.json

Example of a file fixing only the trash category:
{"category_bin": {"path": "Archives / Trash"}}';
$string['configjson_cli_invalidjson'] = 'Invalid JSON: {$a}';
$string['configjson_cli_nochange'] = 'No setting to change.';
$string['configjson_cli_partial'] = 'Errors found while writing: {$a} setting(s) have been written, check the configuration.';
$string['configjson_cli_warning'] = 'Warning: {$a}';
$string['configjson_cli_wrongoptions'] = 'Use either --export or --import=PATH.';
$string['configjson_invalidchoice'] = 'Value not allowed: {$a}';
$string['configjson_notalist'] = 'A list of values is expected.';
$string['configjson_notavalue'] = 'A single value is expected.';
$string['configjson_roleidnotfound'] = 'The role {$a} of this setting does not exist any more on this site.';
$string['configjson_rolenotfound'] = 'Role not found on this site: {$a}';
$string['configjson_unknownsetting'] = 'Unknown setting ignored: {$a}';
$string['configjson_wrongplugin'] = 'This file is the configuration of another plugin: {$a}';
$string['configjson_settings_heading'] = 'Export and import of this configuration (command line)';
$string['configjson_settings_doc'] = '<p>The settings of this page can be exported to a JSON file and imported on other sites with the command line script <code>report/coursemanager/cli/config.php</code>, for example to copy a configuration to identical sites, or to fix a wrong setting (such as the trash category) on many sites at once.</p>
<p>Run the script from the Moodle directory (the <code>public</code> directory since Moodle 5.1), as the user of the web server:</p>
<pre>sudo -u www-data php report/coursemanager/cli/config.php --help</pre>
<p>The script stops if it is run by another user than the owner of the Moodle data directory: run as root, for example, it would create cache files that the web server cannot read, and the site would fail with errors 500.</p>
<p><strong>Options</strong></p>
<ul>
<li><code>--export</code>: writes the whole configuration in JSON, to the screen or, with <code>--file=PATH</code>, to a file.</li>
<li><code>--import=PATH</code>: applies a JSON file.</li>
<li><code>--dry-run</code>: with <code>--import</code>, lists the changes (old value -&gt; new value) without writing anything.</li>
</ul>
<p><strong>Examples</strong></p>
<pre>sudo -u www-data php report/coursemanager/cli/config.php --export --file=/tmp/coursemanager.json
sudo -u www-data php report/coursemanager/cli/config.php --import=/tmp/fix.json --dry-run
sudo -u www-data php report/coursemanager/cli/config.php --import=/tmp/fix.json</pre>
<p><strong>JSON file</strong></p>
<ul>
<li>An import may contain only some settings: the other settings are not changed. A file fixing only the trash category:
<pre>{"category_bin": {"path": "Archives / Trash"}}</pre></li>
<li>The names of the settings are the names shown under each setting of this page (without "report_coursemanager | "). The easiest way to get the format is to export the configuration of a site.</li>
<li>Ids are not the same on every site: roles are given with their short name (<code>"editingteacher"</code>, <code>"student"</code>...), and the trash category with its id number <code>{"idnumber": "TRASH"}</code> or its path <code>{"path": "Category / Subcategory"}</code>, as shown in the list of this page. Each site finds its own ids.</li>
<li>Checkboxes take <code>"1"</code> (checked) or <code>"0"</code>.</li>
</ul>
<p><strong>Checks</strong></p>
<ul>
<li>Every value is checked as in this page before anything is written. If one value is wrong (role or category not found, path matching several categories, value not allowed), nothing is written.</li>
<li>Each change is recorded in Reports &gt; Config changes.</li>
<li>Unknown settings are reported and ignored.</li>
<li>Exit codes, for scripts: 0 success, 1 error, 2 wrong options.</li>
</ul>
<p><strong>Several sites</strong>: for example, with one Moodle directory per site:</p>
<pre>for dir in /var/www/moodle-*/; do
  sudo -u www-data php "$dir/report/coursemanager/cli/config.php" --import=/tmp/fix.json || echo "Failed: $dir"
done</pre>
<p>Run it first with <code>--dry-run</code> to check what will change on each site.</p>';
