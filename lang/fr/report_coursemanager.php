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
$string['title'] = 'Gestion des cours - Enseignants';

// Settings pages.
$string['configtitle'] = 'Course Manager settings';
$string['category_bin'] = 'Catégorie corbeille';
$string['teacherroledashboard'] = 'Rôle enseignant dans les cours';
$string['teacherroledashboard_desc'] = 'Définit le rôle permettant d\'afficher la liste des cours dans le tableau de bord. Par défaut, il s\'agit du rôle Enseignant de Moodle.';
$string['otherteacherroledashboard'] = 'Autres rôles enseignant';
$string['otherteacherroledashboard_desc'] = 'Définit les autres rôles enseignant à prendre en considération dans le compte des enseignants du tableau de bord et des visites des enseignants dans un cours, comme par exemple les Enseignants non éditeur.';
$string['studentrolereport'] = 'Rôle étudiant dans les cours';
$string['studentrolereport_desc'] = 'Définit le rôle étudiant dans les cours pour le calcul des rapports. Par défaut, il s\'agit du rôle Étudiant de Moodle.';
$string['category_bin_desc'] = 'Si un enseignant demande la suppression de son cours, le cours sera déplacé dans cette catégorie avant suppression définitive par les gestionnaires de la plateforme.';
$string['total_filesize_threshold'] = 'Poids maximum d\'un cours';
$string['total_filesize_threshold_desc'] = 'Poids en Mo à partir duquel on souhaite afficher une alerte à l\'enseignant si le <b>total des fichiers du cours</b> dépasse ce seuil.';
$string['coursesize_threshold_desc'] = 'Poids en Mo à partir duquel on souhaite afficher une alerte à l\'enseignant si le <b>poids du cours</b> (fichiers du cours sans ses sauvegardes) dépasse ce seuil.';
$string['unique_filesize_threshold'] = 'Poids maximum d\'un fichier';
$string['unique_filesize_threshold_desc'] = 'Poids en Mo à partir duquel on souhaite afficher une alerte à l\'enseignant si <b>un fichier dans une activité</b> dépasse ce seuil..';
$string['last_access_teacher'] = 'Seuil dernière visite enseignant';
$string['last_access_teacher_desc'] = 'Nombre de jours sans visite d\'un enseignant à partir duquel on affiche une alerte.';
$string['last_access_student'] = 'Seuil dernière visite étudiant';
$string['last_access_student_desc'] = 'Nombre de jours sans visite d\'un étudiant à partir duquel on affiche une alerte.';
$string['delete_period'] = 'Période pour la suppression des cours';
$string['delete_period_desc'] = 'Affiche la période approximative de suppression des cours de la catégorie corbeille. Inscrire un texte comme "début juillet", ou "dans la première quinzaine de mai" pour l\'intégrer à la description de la page de suppression.';
$string['delete_send_mail'] = 'Rôles à prévenir lors de la suppression d\'un cours';
$string['delete_send_mail_desc'] = 'Sélectionnez le ou les rôles qui seront avertis par mail lors de la suppression d\'un cours';
$string['show_report_in_course'] = 'Affichage des rapports dans les cours';
$string['show_report_in_course_desc'] = 'Définit si les rapports sont affichés dans les cours et à quel endroit.';
$string['show_report_in_course_choices_none'] = 'Ne pas afficher';
$string['show_report_in_course_choices_collapse'] = 'Menu déroulant sous la barre d\'admin';
$string['show_report_in_course_choices_popover'] = 'Icônes à côté du titre';
$string['enablemailing'] = 'Activer l\'envoi du mailing aux enseignants';
$string['enablemailing_desc'] = 'Si coché, active l\'envoi des rapports de cours à chaque enseignant. La périodicité du mailing est définie par défaut
tous les 30 jours, et peut être modifiée dans les tâches programmées.';
$string['enablemailing_desc_fortnightly'] = 'Si coché, active l\'envoi des rapports de cours à chaque enseignant. Par défaut, le mailing est envoyé le 1er et le 15 de chaque mois. Cette périodicité peut être modifiée dans les tâches programmées.';
$string['enablecoursecontenttask'] = 'Activer le rapport des cours vides ou lourds';
$string['enablecoursecontenttask_desc'] = 'Si coché, active la tâche permettant de détecter les cours lourds ou sans contenus.';
$string['enableteacherstask'] = 'Activer le rapport sur les inscriptions et visites d\'enseignants';
$string['enableteacherstask_desc'] = 'Si coché, active la tâche permettant de détecter les cours sans enseignants ou sans visites d\'enseignants récents.';
$string['enablestudentstask'] = 'Activer le rapport sur les inscriptions et visites d\'étudiants';
$string['enablestudentstask_desc'] = 'Si coché, active la tâche permettant de détecter les cours sans étudiants ou sans visites d\'étudiants récents.';
$string['enableorphanstask'] = 'Activer le rapport des devoirs orphelins';
$string['enableorphanstask_desc'] = 'Si coché, active la tâche permettant de détecter les fichiers orphelins dans les devoirs.';
$string['mailingtitle_setting'] = 'Objet du mail';
$string['mailingtitle_setting_desc'] = 'Objet pour le mailing envoyé aux enseignants.';
$string['mailingintro_setting'] = 'Introduction du mail';
$string['mailingintro_setting_desc'] = 'Message d\'introduction pour le mailing envoyé aux enseignants.<br>
Vous pouvez utiliser les variables suivantes :<br>
%userfirstname% : prénom de l\'utilisateur<br>
%userlastname% : nom de l\'utilisateur<br>
%coursemanagerlink% : lien vers le gestionnaire de cours';
$string['mailingoutro_setting'] = 'Conclusion du mail';
$string['mailingoutro_setting_desc'] = 'Message de conclusion pour le mailing envoyé aux enseignants.';
$string['navbarlink'] = 'Ajouter un lien direct dans la barre de navigation';
$string['navbarlink_desc'] = 'Si coché, ajoute une icône à coté des notifications pour accéder directement au tableau de bord.';
$string['enablecolumncohorts'] = 'Afficher la colonne Cohortes';
$string['enablecolumncohorts_desc'] = 'Si coché, affiche la colonne indiquant le nombre de cohortes inscrites dans le cours.';
$string['enablecolumnstudents'] = 'Afficher la colonne Étudiants';
$string['enablecolumnstudents_desc'] = 'Si coché, affiche la colonne indiquant le nombre d\'étudiants inscrits dans le cours.';
$string['enablecolumnteachers'] = 'Afficher la colonne Enseignants';
$string['enablecolumnteachers_desc'] = 'Si coché, affiche la colonne indiquant le nombre d\'enseignants inscrits dans le cours.';
$string['enablecolumncoursesize'] = 'Afficher la colonne Poids des fichiers';
$string['enablecolumndisksize'] = 'Afficher la colonne Taille sur le disque';
$string['enablecolumncoursesize_desc'] = 'Si coché, affiche la colonne indiquant le poids total des fichiers du cours.';
$string['enablecolumndisksize_desc'] = 'Si coché, affiche la colonne indiquant la place occupée sur le disque par les fichiers du cours, sauvegardes et corbeille comprises.';
$string['enablecolumncourseweight'] = 'Afficher la colonne Poids du cours';
$string['enablecolumncourseweight_desc'] = 'Si coché, affiche la colonne indiquant le poids du cours : la taille sur le disque sans les sauvegardes du cours.';
$string['configmenuactions'] = '<b>Menu Actions</b>';
$string['configmenuactions_desc'] = 'Choisissez les actions disponibles dans le menu Actions du tableau de bord.';
$string['enableactioncoursefiles'] = 'Lien vers la page des fichiers de cours';
$string['enableactionreset'] = 'Lien vers la réinitialisation simplifiée';
$string['enableactioncohorts'] = 'Lien vers la désinscription des cohortes';
$string['enableactionparams'] = 'Lien vers la page des paramètres du cours';
$string['enablecolumncomparison'] = 'Afficher la colonne de comparaison';
$string['enablecolumncomparison_desc'] = 'Si coché, affiche la colonne permettant de comparer le poids de chaque cours par rapport aux autres cours de la plateforme. Vous pouvez choisir une comparaison basée sur une moyenne ou une médiane.';
$string['aggregationchoice'] = 'Choisissez l\'agrégation pour la comparaison';
$string['aggregationchoice_desc'] = 'Si la comparaison des poids de cours est activée, il est possible de définir s\'il s\'agit d\'une comparaison basée sur une moyenne ou une médiane';
$string['aggregationaverage'] = 'moyenne';
$string['aggregationmedian'] = 'médiane';
$string['aggregationboth'] = 'moyenne et médiane';

// Headings for settings page.
$string['reportssettingsheading'] = 'Paramètres pour le calcul des rapports';
$string['trashsettingsheading'] = 'Paramètres de la catégorie Corbeille et la suppression des cours';
$string['reportsheading'] = 'Rapports';
$string['mailingheading'] = 'Mailing aux enseignants';
$string['dashboardsettingsheading'] = 'Tableau de bord : onglet « Rapports sur les cours »';
$string['exportssettingsheading'] = 'Tableau de bord : onglet « Téléchargements et exports »';

// Banner for courses in categorby bin.
$string['trash'] = 'Ce cours est dans la catégorie à supprimer.';

// Dashboard.
$string['table_course_name'] = 'Nom du cours';
$string['table_course_state'] = 'État';
$string['table_files_weight'] = 'Poids des fichiers';
$string['table_disk_size'] = 'Taille sur le disque';
$string['table_disk_size_help'] = 'Place occupée sur le disque par tous les fichiers du cours et de ses activités, données des participants, <b>sauvegardes du cours</b> et fichiers de la corbeille compris, chaque fichier compté une fois. La couleur du thermomètre compare cette taille au poids maximum d\'un cours ; l\'alerte « cours lourd » se base sur le poids du cours, sans les sauvegardes.';
$string['table_course_weight'] = 'Poids du cours';
$string['table_course_weight_help'] = 'Poids des fichiers du cours et de ses activités, données des participants comprises, <b>sans les sauvegardes du cours</b>. Les fichiers de la corbeille sont inclus.';
$string['table_mbz_size'] = 'Poids MBZ';
$string['table_mbz_size_help'] = 'Poids approximatif d\'une sauvegarde de ce cours (fichier .mbz) <b>sans données utilisateurs</b>, avant compression. Les rendus de devoirs, messages de forums et autres données des participants ne sont pas comptés, ni les sauvegardes et la corbeille du cours.';
$string['table_size_comparison_median'] = 'Comparaison<br />Poids médian';
$string['table_size_comparison_average'] = 'Comparaison<br />Poids moyen';
$string['table_enrolled_cohorts'] = 'Cohortes';
$string['table_enrolled_students'] = 'Étudiants';
$string['table_enrolled_teachers'] = 'Enseignants';
$string['table_recommendation'] = 'Recommandations';
$string['table_actions'] = 'Actions';
$string['empty_settings'] = 'Certains paramètres du plugin sont manquants ; contactez l\'administrateur Moodle';
$string['weight_not_calculated'] = 'Poids non calculé actuellement';
$string['head_median'] = 'Comparaison avec la taille médiane du cours';
$string['head_median_help'] = "Cette colonne compare la taille de chaque cours avec la taille médiane calculée :
<ul>
<li><i class='fa fa-arrow-circle-down text-success'></i> indique que la taille du cours est supérieure à la médiane ;</li>
<li><i class='fa fa-arrow-circle-up text-danger'></i> indique que la taille du cours est inférieure à la médiane ;</li>
<li><i class='fa fa-question-circle text-info'></i> indique que la taille du cours est nulle ou non calculée encore.</li>
</ul>";
$string['head_average'] = 'Comparaison avec la taille moyenne du cours';
$string['head_average_help'] = "Cette colonne compare la taille de chaque cours avec la taille moyenne calculée :
<ul>
<li><i class='fa fa-arrow-circle-down text-success'></i> indique que la taille du cours est supérieure à la moyenne ;</li>
<li><i class='fa fa-arrow-circle-up text-danger'></i> indique que la taille du cours est inférieure à la moyenne ;</li>
<li><i class='fa fa-question-circle text-info'></i> indique que la taille du cours est nulle ou non calculée encore.</li>
</ul>";

// Actions.
$string['menudeletecourse'] = 'Mettre à la corbeille';
$string['menucoursefilesinfo'] = 'Voir les fichiers';
$string['menureset'] = 'Réinitialiser';
$string['menuenrolcohorts'] = 'Ajouter des cohortes';
$string['menuunenrolcohorts'] = 'Désinscrire les cohortes';
$string['menucourseparameters'] = 'Paramètres du cours';
$string['menurestorecourse'] = 'Restaurer le cours';

// Alerts and reports on dashboard.
$string['course_state_visible'] = 'Visible';
$string['course_state_hidden'] = 'Caché';
$string['course_state_trash'] = 'Corbeille';
$string['see_advices'] = 'Résumé des recommandations';
$string['advices_for_course'] = 'Préconisations pour le cours ';
$string['total_filesize_alert'] = '<b>Le poids de ce cours est important.</b><br />Nous vous invitons à consulter <a href="course_files.php?courseid={$a->courseid}">l\'interface de gestion des fichiers de ce cours</a> pour voir les éléments les plus lourds, et éventuellement y apporter des solutions.';
$string['empty_course_alert'] = '<b>Ce cours semble vide.</b><br />Actuellement, ce cours ne contient que le forum natif de Moodle. Si ce cours n\'a pas vocation à évoluer, nous vous invitons à le supprimer.';
$string['last_access_multiple_teacher_alert'] = '<b>Pas de visites d\'enseignants depuis plus de {$a->limit_visit} mois.</b><br />Aucun  enseignant inscrits n\'a visité ce cours durant cette période. Si personne ne l\'utilise, pensez à le supprimer.';
$string['last_access_unique_teacher_alert'] = '<b>Vous n\'avez pas visité ce cours depuis plus de {$a->limit_visit} mois.</b><br />Aucun autre enseignant n\'y figure. Si vous n\'utilisez plus ce cours, pensez à le supprimer.';
$string['last_access_student_alert'] = '<b>Pas de visites d\'étudiants depuis plus de {$a->limit_visit} mois.</b><br />Aucun étudiant inscrit à votre cours n\'a visité ce cours durant cette période. Si ce cours n\'a plus d\'utilité , pensez à le supprimer.';
$string['empty_student_alert'] = '<b>Pas d\'étudiants inscrits.</b><br />Aucun utilisateur n\'est inscrit dans ce cours avec le rôle Étudiant. Si ce cours n\'est pas utilisé, pensez à le supprimer.';
$string['orphan_submissions_alert'] = '<b>Devoirs "orphelins"</b><br />Ce cours contient {$a->assigns} activité(s) Devoir avec {$a->filescount} fichiers invisibles, c\'est-à-dire déposés par des étudiants désinscrits du cours. Ces fichiers représentent un poids de {$a->filesize} Mo, pensez à réinitialiser le devoir ou à supprimer l\'activité .';
$string['no_advices'] = '<b>Pas de préconisations spécifiques.</b><br />Il n\'y a pas de remarques particulières sur ce cours quant à son poids ou son utilisation.';
$string['no_course_to_show'] = '<h2>Pas de cours</h2>Vous n\'êtes inscrit dans aucun cours avec un rôle permettant de l\'administrer avec cette interface.';
$string['closereportmodal'] = 'Fermer la fenêtre de rapport';

// Page for course deletion.
$string['title_move_confirm'] = 'Demande de suppression du cours';
$string['move_confirm'] = '
<div class="alert alert-danger"><h5>Lisez attentivement les indications ci-dessous !</h5></div>
<p><b>Cette page vous permet de demander la suppression du cours que vous n\'utilisez plus.</b><br/>Si vous confirmez la suppression, le cours sera dans un premier temps caché aux étudiants, puis déplacé dans une catégorie de Moodle servant de corbeille. Il sera ensuite supprimé par les administrateurs Moodle <b>{$a->delete_period}</b>.</p>

<p> Notez que vous aurez toujours accès à ce cours avant sa suppression définitive, si vous souhaitez récupérer des éléments. De même, vous aurez également toujours la possibilité de restaurer le cours hors de la corbeille depuis l\'interface de gestion de vos cours.</p>

<p> Avant de mettre votre cours à la corbeille, nous vous conseillons  de sauvegarder si besoin les fichiers contenus dans le cours ainsi que la banque de questions. <b>Une fois votre cours supprimé, ces éléments seront définitivement perdus et non récupérables.</b></p><br />
';
$string['delete_several_teachers'] = '<h4><i class="fa fa-exclamation-triangle"></i> ATTENTION ! D\'AUTRES ENSEIGNANTS SONT INSCRITS DANS CE COURS !</h4>
Si vous n\'avez pas informé vos collègues de la suppression de ce cours, nous vous invitons à le faire dès à présent.<br/>La demande de suppression d\'un cours enverra en effet une <b>alerte
à tous les enseignants listés ci-dessous</b> pour leur signifier que vous avez demandé à supprimer ce cours.<br /><br />
<h5>Autres enseignants de ce cours</h5>';
$string['delete_wish'] = 'Que souhaitez-vous faire ?';
$string['button_move_confirm'] = 'Confirmer la suppression';
$string['button_save_questionbank'] = 'Sauvegarder la banque de questions';
$string['button_save_course'] = 'Sauvegarder tout le cours';
$string['mail_subject_delete'] = 'Cours supprimé - {$a->course}';
$string['mail_message_delete_oneteacher'] = 'Bonjour,<br />
Le cours {$a->course} a été déplacé dans la catégorie Corbeille, en attente de sa suppression définitive qui interviendra {$a->delete_period}. Dans l\'intervalle, ce cours reste accessible, notamment si vous souhaitez y récupérer des ressources.<br />
Si vous souhaitez le conserver, vous pouvez le restaurer hors de la corbeille depuis l\'interface de gestion de vos cours.';
$string['mail_message_delete_main_teacher'] = 'Bonjour,<br />
Le cours {$a->course} a été déplacé dans la catégorie Corbeille, en attente de sa suppression définitive qui interviendra {$a->delete_period}. Dans l\'intervalle, ce cours reste accessible, notamment si vous souhaitez y récupérer des ressources.<br />
Si vous souhaitez le conserver, vous pouvez le restaurer hors de la corbeille depuis l\'interface de gestion de vos cours.<br />
NOTE : ce cours contenait {$a->count_teacher} autres utilisateurs inscrits comme Enseignants. Un message leur a également été adressé pour leur indiquer que vous êtes à l\'origine de cette suppression. Étant également enseignants, ces personnes pourront également restaurer ce cours ou y récupérer des ressources.';
$string['mail_message_delete_other_teacher'] = 'Bonjour,<br />
Le cours {$a->course}, dans lequel vous êtes inscrit⋅e comme enseignant⋅e, a été déplacé dans la catégorie Corbeille par {$a->deleter}, en attente de sa suppression définitive qui interviendra {$a->delete_period}. Dans l\'intervalle, ce cours reste accessible, notamment si vous souhaitez y récupérer des ressources.<br />
Si vous souhaitez le conserver, vous pouvez le restaurer hors de la corbeille depuis l\'interface de gestion de vos cours, sous réserve de prévenir les autres enseignants.<br />';
$string['delete_already_moved'] = 'Ce cours est déjà déplacé dans la catégorie Corbeille.';

// Page - Course restore.
$string['title_restore_confirm'] = 'Restauration d\'un cours de la Corbeille';
$string['restore_confirm'] = '<p>Cette page vous permet de restaurer un cours initialement prévu pour être supprimé, en le déplaçant
hors de la catégorie Corbeille de Moodle.</p>
<p class="alert alert-info"><i class="fa fa-info-circle"></i> NOTE : ne restaurez pas votre cours dans la catégorie <b>"{$a->trash_category}"</b> : cette catégorie sert précisément de corbeille et son contenu sera définitivement supprimé <b>{$a->delete_period}</b>.</p>';
$string['button_restore_confirm'] = 'Confirmer la restauration';
$string['restore_already_moved'] = 'Ce cours n\'est pas dans la catégorie Corbeille !.';
$string['trash_notset'] = 'La catégorie corbeille n\'est pas réglée. Un administrateur de la plateforme doit la définir dans les réglages du plugin Course Manager.';
$string['trash_norights'] = 'Vous n\'avez pas le droit de déplacer ce cours dans la catégorie corbeille. Contactez un gestionnaire de la plateforme.';
$string['trash_rights_info'] = 'Droits nécessaires pour la corbeille';
$string['trash_rights_info_desc'] = '<p>Mettre un cours à la corbeille demande seulement le droit de modifier le cours (moodle/course:update), comme dans le plugin d\'origine : les enseignants peuvent mettre leurs cours à la corbeille, pourvu que la catégorie corbeille soit réglée.</p>
<p>Restaurer un cours depuis la corbeille est un changement de catégorie : Course Manager utilise les droits natifs de Moodle. Avec les rôles par défaut, un enseignant ne les a pas, et l\'action « Restaurer le cours » n\'est pas affichée dans le tableau de bord. Pour permettre aux enseignants de restaurer leurs cours :</p>
<ul>
<li>donner la capacité <b>moodle/course:changecategory</b> au rôle enseignant (Administration du site > Utilisateurs > Permissions > Définition des rôles) ;</li>
<li>donner la capacité <b>moodle/course:create</b> dans la catégorie de destination.</li>
</ul>';
$string['restore_norights'] = 'Vous n\'avez pas le droit de déplacer ce cours dans une autre catégorie. Contactez un gestionnaire de la plateforme pour le restaurer.';
$string['error_category'] = 'Mauvaise catégorie sélectionnée';
$string['orphans_invalidassign'] = 'Ce devoir ne fait pas partie de la liste des devoirs avec des remises orphelines.';
$string['noteachers_invalidcourse'] = 'Ce cours ne fait pas partie de la liste des cours sans enseignant.';
$string['noteachers_notrash'] = 'La catégorie corbeille n\'est pas définie dans les réglages du plugin.';
$string['select_restore_category'] = 'Choisissez la catégorie de restauration du cours';

// Page - Files information.
$string['coursesize'] = 'Taille du cours';
$string['coursereport'] = 'EXPLICATIONS - A venir !';
$string['totalsize'] = 'Poids total des fichiers du cours : ';
$string['totalsize_disk'] = 'Poids total des fichiers du cours (sur le disque, données utilisateurs comprises) : ';
$string['watchedfilessize'] = 'Poids des fichiers les plus surveillés : ';
$string['watchedfilessizedetails'] = 'Ces fichiers les plus surveillés proviennent des activités les plus utilisées : Dossier, Fichier, Forum, Devoir et Étiquette.';
$string['plugin'] = 'Type d\'activité';
$string['size'] = 'Poids en Mo';
$string['comment'] = 'Commentaires et conseils';
$string['number_of_files'] = 'Nombre de fichiers';
$string['warn_heavy_assign'] = 'Les devoirs suivants représentent un poids important de fichiers :';
$string['warn_heavy_assign_help'] = '<b>Pensez à surveiller ce devoir</b> : lorsque les dépôts des étudiants auront été récupérés, n\'oubliez pas de supprimer cette activité
ou de réinitialiser votre cours afin de ne pas l\'encombrer.';
$string['empty_files_course'] = 'Ce cours ne semble pas contenir de fichiers actuellement. Aucune action n\'est à envisager.';
$string['warn_big_files'] = 'Les fichiers suivants présentent un <b>poids importants</b> :';
$string['warn_big_files_help'] = 'Si le poids d\'un fichier est important, voici quelques conseils pour le réduire, ou atténuer son impact sur Moodle :<ul>
<li>zippez votre fichier ;</li>
<li>s\'il contient des images, réduisez leur résolution pour dimuner leur taille ;</li>
<li>déposez votre fichier sur le repository OwnCloud ;</li>
<li></li>
</ul>';
$string['warn_videos'] = 'Les fichiers suivants sont des <b>vidéos</b>, pensez à les déplacer :';
$string['warn_videos_help'] = 'Les vidéos doivent de préférence être d\'abord déposées sur la WebTV de l\'université, puis insérées dans votre cours
à l\'aide de l\'activité UbiCast. Pour plus d\'informations, consultez le tutoriel d\'aide de la WebTV.';
$string['warn_orphans'] = 'Les devoirs suivants comportant des <b>fichiers orphelins</b> :';
$string['warn_orphans_help'] = '<p>Si un étudiant a déposé un devoir mais qu\'il n\'est plus inscrit dans le cours, son fichier n\'apparaitra plus dans
l\'interface de l\'activité, mais en réalité il est toujours présent !</p>
<p>Pour y remédier, vous devez : <ul>
<li>soit supprimer l\'activité Devoir contenant les fichiers orphelins ;</li>
<li>soit réinitialiser l\'ensemble de l\'activité Devoir pour tout votre cours.</li></ul></p>';
$string['global_chart'] = 'Répartition des poids de fichiers par activité';
$string['warn_recyclebin'] = '<p class="alert alert-info"><i class="fa fa-info-circle"></i> <b>Attention</b> : la Corbeille de cours est activée sur ce site. Si vous
avez supprimé des fichiers, ils seront comptabilisés tant que la corbeille n\'est pas vidée par un enseignant ou par la tâche synchronisée de Moodle.</p>';

// Page for global reset.
$string['reset_info'] = '<p class="alert alert-success"><i class="fa fa-info-circle"></i> La fonction de réinitialisation d\'un cours permet de supprimer une série de données personnelles rattachées à votre cours. <b>La réinitialisation ne supprimera pas vos activités ou ressources disponibles dans votre cours</b>. Elle sert uniquement à retirer certaines données de votre cours.</p>
<p>En lançant la réinitialisation depuis cette page, cela entraînera la suppression :<ul>
<li>des <b>suivis d\'achèvements</b> des ressources et activités ;</li>
<li>des <b>notes dans le carnet de notes</b> ;</li>
<li>des <b>groupes et groupements</b> ;</li>
<li>des <b>dépôts étudiants dans les activités Devoir</b> ;</li>
<li>des <b>messages de forum</b> ;</li>
<li>des <b>tentatives dans les Tests</b> ;</li>
<li> des <b>cohortes inscrites</b> à votre cours (<span class="text-danger"><b>ATTENTION</b> : la fonction peut prendre un certain temps suivant le nombre de cohortes et d\'étudiants inscrits !).</span></li></ul></p>
<p>Aucune autre données ne sera supprimée.</p>
<p>Si vous ne souhaitez pas réinitialiser tous ces éléments ou si vous souhaitez vider d\'autres contenus (wiki, bases de données...), il vous est
 possible de <a href="/course/view.php?id="><b>sélectionner les éléments que vous souhaitez réinitialiser</b></a> depuis la fonction disponible dans votre cours.<br />
Vous pouvez également choisir de <b>désinscrire uniquement vos cohortes</b> sans toucher aux contenus. Il est à noter que désinscrire des étudiants fait également disparaître
 les données des étudiants.</p>
<h5 class="alert alert-primary"><i class="fa fa-question-circle-o"></i> <b>Que souhaitez-vous faire ?</b></h5>
';
$string['reset_result'] = '<p><b>Votre cours a été réinitialisé.</b></p>
<p><b>Rappel</b> : aucune ressource ou activité n\'a été supprimée. Seules les données personnelles des activités devoirs, quiz et forum, ainsi que les notes et
 les cohortes ont été retirées. Si vous souhaitez réinitialiser d\'autres activités (wiki, feedback, base de données...), utilisez la fonction de réinitialisation
 depuis votre cours.</p>';
$string['resetcoursescheduled'] = 'La réinitialisation du cours a été programmée. Elle sera exécutée automatiquement sous peu.';

// Page of bulk unenroll cohorts.
$string['title_delete_cohort_confirm'] = 'Désinscription des cohortes';
$string['delete_cohort_confirm'] = 'A l\'aide de cette fonction, vous avez la possibilité de désinscrire les étudiants en supprimant les cohortes invitées dans votre cours.<br />
Pour rappel, la suppression des cohortes fera également disparaître les données des étudiants telles que les messages de forum ou les notes.<br />
<b>IMPORTANT : </b> désinscrire les cohortes ne supprime pas les devoirs déposés, tentatives de QCM etc. qui peuvent
représenter une place importante dans votre cours. Pensez à également réinitialiser votre cours !
<p class="alert alert-primary"><i class="fa fa-question-circle-o"></i> <b>ATTENTION :</b> selon le nombre de cohortes à désinscrire, ce processus peut prendre du temps.</p>
';
$string['button_delete_cohort_confirm'] = 'Désinscrire les cohortes';
$string['no_cohort'] = '<p class="alert alert-info">Aucune cohorte n\'est actuellement inscrite dans ce cours !</p>';
$string['deletecohortsscheduled'] = 'Votre demande de désinscription des cohortes a été enregistrée pour ce cours et sera exécutée automatiquement
dans quelques instants.';

// Admin dashboard page.
$string['admin_course_managerinfo'] = '<p>Cette page donne accès aux différents outils du plugin Course Manager réservés aux administrateurs Moodle.
Pour accéder aux paramètres du plugin, rendez-vous dans Plugins > Rapports > Course Manager.</p>';
$string['table_tool_name'] = '<p>Outil</p>';
$string['table_tool_description'] = '<p>Description</p>';

// Admin page for orphan submissions.
$string['title_admin_orphan_submissions'] = '<b>Gestion des dépôts de devoirs orphelins</b>';
$string['table_assign_name'] = 'Nom du devoir';
$string['table_files_count'] = 'Nombre de fichiers cachés';
$string['table_last_submission'] = 'Date du dernier dépôt de devoir';
$string['admin_orphan_submissions_info'] = '<p>Les devoirs orphelins désignent des activités Devoir contenant des dépôts effectués par un utilisateur qui n\'est plus incrit dans le cours.
 <b>Ces dépôts sont alors invisibles pour les enseignants, qui ne peut les faire apparaître qu\'en réinscrivant les utilisateurs concernés.</b> Si une activité Devoir est réutilisée chaque année
 sans réinitialiser le cours, le poids de ces fichiers peut rapidement devenir important.<br />
 Cette page permet de supprimer ces devoirs invisibles <b>sans toucher aux devoirs déposés par des utilisateurs actuellement inscrits au cours.</b></p>';
$string['deleteorphansubmissionsconfirm'] = 'Souhaitez-vous supprimer définitivement les dépôts orphelins de ce devoir ? Cette action est irréversible.';
$string['noassign'] = 'Il n\'y a aucune activité Devoir dans les cours de cette plateforme.';
$string['deleteorphans'] = 'Supprimer les devoirs orphelins';
$string['assignwithgroups'] = 'Ce devoir est paramétré en mode groupe et ne peut être réinitialisé avec Course Manager';

// Admin page for files distribution in files table.
$string['title_admin_files_distribution'] = '<b>Répartition des fichiers par zones</b>';
$string['admin_files_distribution_info'] = '<p>Cet outil offre un aperçu des différentes zones de stockage de la table des fichiers, et le poids total des fichiers qui y sont rattachés.
 Il permet ainsi de détecter une éventuelle anomalie, sur une zone anormalement chargée, ou d\'avoir un simple panorama des zones les plus sollicitées.</p>';
$string['filesdistributiontablecomponent'] = 'Composant';
$string['filesdistributiontotalweight'] = 'Poids total des fichiers en Mo';
$string['filesdistributiontotalfiles'] = 'Nombre de fichiers';

// Admin page for courses without teachers.
$string['title_admin_no_teacher_courses'] = '<b>Gestion des cours sans enseignants</b>';
$string['admin_no_teacher_courses_info'] = '<p>Les cours peuvent se retrouver sans enseignant si la personne qui détenait ce rôle se désinscrit intentionnellement ou non du cours,
 ou si son compte n\'existe plus. Cet outil permet de recenser les cours concernés, et éventuellement de les basculer dans la catégorie Cours sans enseignants.</p>';
$string['adminnoteachercoursesnote'] = '<ul><li>Les informations concernant le poids du cours et le nombre de modules ne sont pas calculés en temps réel,
 mais proviennent des rapports automatiques.</li><li>Les informations concernant le dernier log enseignant sont déduites à partir du champ edulevel de la table des
 logs et sont à titre indicatif. Les permissions modifiées dans un cours peuvent fausser ce résultat.</li></ul>';
$string['adminnoteachercoursesweight'] = '<ul class="alert alert-warning">La tâche calculant le poids des cours est activée. Les cours pour lesquels le poids n\'a pas encore été calculé n\'apparaitront pas dans cette liste. Si besoin, lancez la tâche manuellement ou attendez le prochain passage du cron.';
$string['tablecountenrolledstudents'] = 'Étudiants';
$string['tablelastaccess'] = 'Dernier accès au cours';
$string['tablehascontents'] = 'Nombre de contenus du cours';
$string['tablecourseweight'] = 'Poids du cours';
$string['tablecountmodules'] = 'Nombre de modules';
$string['tablelastteacherlog'] = 'Dernier log enseignant';
$string['tablelastteacher'] = 'Dernier enseignant actif';
$string['deletecoursewithoutteachersconfirm'] = 'Souhaitez-vous déplacer ce cours dans la catégorie Corbeille définie par Course Manager ?';
$string['emptytablenoteacherincourses'] = 'Pas de résultats : tous les cours contiennent au moins un enseignant';

// Admin page for statistics.
$string['title_admin_stats'] = '<b>Statistiques</b>';
$string['admin_stats_info'] = '<p>Cette page propose des statistiques généralement basée sur les rapports produits par Course Manager.
Il propose également des informations concernant certains aspects étudiés par le plugin, comme les courses sans enseignants ou le nombre de cours dans la corbeille.</p>';
$string['stats_title_courses'] = 'Statistiques des cours';
$string['stats_count_courses'] = 'Nombre de cours';
$string['stats_count_courses_desc'] = 'Nombre total de cours Moodle sur votre instance.';
$string['stats_count_courses_trash'] = 'Cours à la corbeille';
$string['stats_count_courses_trash_desc'] = 'Nombre de cours se trouvant dans la catégorie Corbeille de Course Manager.';
$string['stats_weight_courses_trash'] = 'Poids de la corbeille';
$string['stats_weight_courses_trash_desc'] = 'Poids total des fichiers des cours de la catégorie Corbeille de Course Manager.';
$string['stats_title_contents'] = 'Contenus et poids des cours';
$string['stats_heavy_courses'] = 'Cours lourds';
$string['stats_heavy_courses_desc'] = 'Cours pesant plus de {$a->totalfilesizethreshold} Mo (limite définie dans les paramètres de Course Manager).';
$string['stats_empty_courses'] = 'Cours vides';
$string['stats_empty_courses_desc'] = 'Nombre de cours contenant uniquement le forum des annonces.';
$string['stats_files_orphan_submissions'] = 'Total de devoirs orphelins';
$string['stats_files_orphan_submissions_desc'] = 'Nombre de fichiers déposés comme devoirs par des étudiants désinscrits.';
$string['stats_weight_courses_orphan_submissions'] = 'Poids des devoirs orphelins';
$string['stats_weight_courses_orphan_submissions_desc'] = 'Somme des fichiers considérés comme devoirs orphelins';
$string['stats_heaviest_course'] = 'Cours le plus lourd';
$string['stats_heaviest_course_desc'] = 'Cours pesant le plus lourd sur votre instance d\'après les rapports Course Manager.';
$string['stats_title_enrolls_visits'] = 'Inscriptions et visites';
$string['stats_count_courses_without_teachers'] = 'Cours sans enseignants';
$string['stats_count_courses_without_teachers_desc'] = 'Nombre de cours sans utilisateurs inscrits comme enseignant';
$string['stats_count_courses_without_visit_teachers'] = 'Cours sans visite d\'enseignants';
$string['stats_count_courses_without_visit_teachers_desc'] = 'Nombre de cours où aucun enseignant ne s\'est connecté depuis plus de {$a->lastaccessteacher} jours.';
$string['stats_count_courses_without_students'] = 'Cours sans étudiants';
$string['stats_count_courses_without_students_desc'] = 'Nombre de cours sans utilisateurs inscrits comme étudiant.';
$string['stats_count_courses_without_visit_students'] = 'Cours sans visite d\'étudiants';
$string['stats_count_courses_without_visit_students_desc'] = 'Nombre de cours où aucun étudiant ne s\'est connecté depuis plus de {$a->lastaccessstudent} jours.';

// Confirmation alert on dashboard.
$string['confirm_cohort_unenrolled_title'] = 'Cohortes supprimées';
$string['confirm_cohort_unenrolled_message'] = 'Les cohortes ont bien été désinscrites du cours.';
$string['confirm_course_deleted_title'] = 'Cours supprimé';
$string['confirm_course_deleted_message'] = 'Le cours a été déplacé dans la corbeille et sera définitivement supprimé ';
$string['confirm_course_restored_title'] = 'Cours restauré';
$string['confirm_course_restored_message'] = 'Le cours a été déplacé hors de la corbeille et ne sera plus supprimé. Note : le cours restauré n\'est pas visible
 par les étudiants, modifiez les paramètres du cours si nécessaire.';

// Events.
$string['course_dashboard_viewed'] = 'Tableau de bord Enseignants consulté';
$string['course_trash_moved'] = 'Cours déplacé dans la catégorie Corbeille';
$string['event_orphan_submissions_deleted'] = 'Remises orphelines supprimées';
$string['event_aliases_converted'] = 'Alias de fichiers convertis';
$string['event_aliases_reverted'] = 'Conversion des alias de fichiers annulée';
$string['event_wiris_converted'] = 'Formules Wiris converties en LaTeX';
$string['event_wiris_reverted'] = 'Conversion des formules Wiris annulée';
$string['course_files_viewed'] = 'Page des fichiers de cours consultée';
$string['course_global_reset'] = 'Cours réinitialisé';
$string['course_cohort_unenrolled'] = 'Cohortes désinscrites';
$string['course_restored'] = 'Cours restauré hors de la catégorie Corbeille';

// Other.
$string['capability_problem'] = 'Vous n\'avez pas la permission d\'afficher cette page.';
$string['unknown'] = 'Inconnu';

// Dashboard filters.
$string['text_filter'] = 'Saisissez quelques caractères du nom du cours';
$string['all_courses'] = 'Tous les cours';
$string['no_content'] = 'Pas de contenus';
$string['no_visit_student'] = 'Pas de visites d\'étudiant';
$string['no_visit_teacher'] = 'Pas de visites d\'enseignants';
$string['no_student'] = 'Aucun étudiant inscrit';
$string['heavy_course'] = 'Poids important';
$string['orphan_submissions_button'] = 'Devoirs orphelins';
$string['ok'] = 'Aucune remarque';

// Tasks.
$string['runreportstask'] = 'Calcul des rapports pour Course Manager';
$string['mailingtask'] = 'Mailing des rapports Course Manager aux enseignants';
$string['runorphansubmissionstask'] = 'Calcul du rapport Course Manager des devoirs orphelins';
$string['runcoursecontentreporttask'] = 'Calcul des rapports Course Manager des cours vides ou lourds';
$string['runstudentvisitreporttask'] = 'Calcul des rapports Course Manager des cours sans étudiants ou sans visites d\'étudiants';
$string['runteachervisitreporttask'] = 'Calcul des rapports Course Manager des cours sans enseignants ou sans visites d\'enseignants';
$string['runcleanreportstask'] = 'Nettoyage des rapports Course Manager';

// Warning displays in courses.
$string['course_alert_heavy'] = 'Le <b>poids des fichiers</b> rattachés à ce cours est actuellement de <b>{$a->size}</b>. Pensez à faire du tri vos documents, à réinitialiser les activités ou à déplacer les fichiers volumineux.<br /><b>{$a->heavy_link}</b>';
$string['course_alert_heavy_coursesize'] = 'Le <b>poids de ce cours</b> (sans ses sauvegardes) est actuellement de <b>{$a->size}</b>. Pensez à faire du tri vos documents, à réinitialiser les activités ou à déplacer les fichiers volumineux.<br /><b>{$a->heavy_link}</b>';
$string['course_alert_no_visit_teacher'] = 'Aucun <b>enseignant</b> n\'a visité ce cours <b>depuis plus de {$a->no_teacher_time} jours</b>. Pensez à supprimer ce cours si vous ne l\'utilisez plus.<br /><b>{$a->delete_link}</b>';
$string['course_alert_no_visit_student'] = 'Aucun <b>étudiant</b> n\'a visité ce cours <b>depuis plus de {$a->no_student_time} jours</b>. S\'il n\'a pas vocation à être conserver, pensez à le supprimer ou à le réinitialiser.<br /><b>{$a->delete_link} | {$a->reset_link}</b>';
$string['course_alert_no_student'] = '<b>Aucun étudiant n\'est actuellement inscrit dans ce cours</b>. Si ce cours n\'a plus vocation à accueillir des utilisateurs, pensez à le supprimer !<br /><b>{$a->delete_link}</b>';
$string['course_alert_empty'] = 'Ce cours ne propose <b>aucun contenu</b> en dehors du forum de base. Pensez à le supprimer s\'il n\'est pas utilisé. <br /><b>{$a->delete_link}</b>';
$string['course_alert_orphan_submissions'] = 'Ce cours contient des activités Devoir, contenant des dépôts effectués par des étudiants qui ne sont plus inscrits au cours. Ces dépôts invisibles peuvent représenter un poids important ! Pensez à réinitialiser ces activités.</b>';
$string['more_information'] = 'Plus d\'informations';
$string['text_link_delete'] = 'Supprimer ce cours';
$string['text_link_reset'] = 'Réinitialiser';
$string['collapse_show_report'] = 'Afficher le rapport';
$string['warntextcoursetrash'] = 'ATTENTION : ce cours se trouve dans la catégorie Corbeille et sera supprimé ultérieurement. Si vous souhaitez le conserver, utilisez Course Manager pour le déplacer dans une autre catégorie.';
$string['warntextcategorytrash'] = 'ATTENTION : cette catégorie de cours est utilisée comme corbeile par l\'outil Course Manager. Tous les cours sont appelés à être supprimés ultérieurement. Si vous souhaitez conserver des cours, merci de les déplacer dans une autre catégorie.';

// Mailing.
$string['mailingtitle'] = 'Course Manager - Rapport de vos cours';
$string['mailingintro'] = '<p>Bonjour %userfirstname%,</p>
<p>Course Manager est un rapport dédié aux enseignants pour gérer leurs cours, qui propose une série d\'outils et de conseils pour leur entretien. Ces conseils vous sont résumés dans le mail ci-dessous, qui vous indique les cours concernés pour chaque type de rapport.</p>
<p><b>Ces informations sont des conseils généraux et non un avertissement. Leur but est d\'attirer votre attention sur certains aspects de la gestion de vos cours, et de donner des clés pour une bonne pratique de l\'utilisation de Moodle.</b></p>
<p>Pour plus d\'informations, consultez également votre espace <a href="%coursemanagerlink%">Course Manager</a>';
$string['mailingoutro'] = '<p>Pour plus d\'informations sur ces rapports, contactez le support.';
$string['mailingddescreportempty'] = 'Les cours de cette liste ne proposent aucun contenu, à l\'exception du forum de base.';
$string['mailingddescreportnovisitstudent'] = 'Les cours suivants n\'ont pas enregistré de visite d\'étudiants depuis une longue période.</b> ';
$string['mailingddescreportnostudent'] = 'Il n\'y a aucun étudiant inscrit dans les cours suivants.';
$string['mailingddescreportnovisitteacher'] = 'Les cours suivants n\'ont pas enregistré de visite d\'enseignants depuis une longue période';
$string['mailingddescreportheavy'] = 'Le poids des fichiers rattachés à ce cours est important. Cliquez sur un cours pour afficher la décomposition des fichiers.';
$string['mailingddescreportorphansubmissions'] = 'Les activités Devoir de ces cours contiennent des dépôts effectués par des étudiants qui ne sont plus inscrits. Ces dépôts invisibles peuvent représenter un poids important !';

// Privacy.

// Capabilities.
$string['coursemanager:viewreport'] = 'Voir les rapports dans les cours si activé';
$string['coursemanager:admintools'] = 'Utiliser les outils admin dans la section Rapports';

// JS translations for datatables.
$string['dt_lengthmenu'] = 'Afficher _MENU_ résultats';
$string['dt_info'] = 'Résultats _START_ à _END_ sur _TOTAL_';
$string['dt_infoempty'] = 'Aucun résultat';
$string['dt_infofiltered'] = '(filtré sur _MAX_ au total)';
$string['dt_zerorecords']  = 'Aucun cours trouvé';
$string['dt_nofilterresult'] = 'Aucun cours ne correspond au filtre « _FILTER_ ».';
$string['dt_first'] = '«';
$string['dt_last'] = '»';
$string['dt_next'] = '›';
$string['dt_previous'] = '‹';

// Tab - Downloads and exports.
$string['enabletabexports'] = 'Onglet « Téléchargements et exports »';
$string['enabletabexports_desc'] = 'Affiche un second onglet dans le tableau de bord enseignant, pour lancer des sauvegardes de cours (.mbz) avec les réglages de sauvegarde par défaut du site et les télécharger.';
$string['enablecolumnlastbackup'] = 'Colonne « Dernière sauvegarde »';
$string['enablecolumnlastbackup_desc'] = 'Affiche la date de la sauvegarde la plus récente de chaque cours dans l\'onglet « Téléchargements et exports ».';
$string['enablecolumnprogress'] = 'Colonne « Progression »';
$string['enablecolumnprogress_desc'] = 'Affiche l\'avancement des sauvegardes en cours de chaque cours dans l\'onglet « Téléchargements et exports ». Quand la colonne est masquée, la page est quand même rechargée à la fin des sauvegardes.';
$string['tab_reports'] = 'Rapports sur les cours';
$string['tab_exports'] = 'Téléchargements et exports';
$string['table_last_backup'] = 'Dernière sauvegarde';
$string['table_download'] = 'Téléchargement';
$string['table_backup_action'] = 'Action';
$string['no_backup'] = 'Aucune sauvegarde';
$string['download_backup'] = 'Télécharger';
$string['launch_backup'] = 'Lancer la sauvegarde';
$string['backup_in_progress'] = 'Sauvegarde en cours…';
$string['backup_launched'] = 'La sauvegarde du cours « {$a} » est lancée. Elle s\'effectue en arrière-plan avec les réglages de sauvegarde par défaut du site : le lien de téléchargement apparaîtra ici une fois la sauvegarde terminée.';
$string['backup_done'] = 'La sauvegarde du cours « {$a} » est terminée. Vous pouvez la télécharger dans le tableau ci-dessous.';
$string['backup_already_pending'] = 'Une sauvegarde du cours « {$a} » est déjà en cours.';
$string['course_backup_launched'] = 'Sauvegarde de cours lancée';
$string['course_backup_downloaded'] = 'Sauvegarde de cours téléchargée';
$string['backup_last_download_date'] = 'Dernier téléchargement : {$a}';
$string['backup_download_privacy_path'] = 'Dernier téléchargement de la sauvegarde du cours';
$string['privacy:metadata:backupdownload'] = 'Dernier téléchargement de la sauvegarde de chaque cours depuis l\'onglet « Téléchargements et exports ».';
$string['privacy:metadata:backupdownload:userid'] = 'L\'utilisateur qui a téléchargé la sauvegarde.';
$string['privacy:metadata:backupdownload:courseid'] = 'Le cours de la sauvegarde.';
$string['privacy:metadata:backupdownload:timedownloaded'] = 'La date du téléchargement.';
$string['backuperrordelay'] = 'Délai avant erreur de sauvegarde (minutes)';
$string['backuperrordelay_desc'] = 'Dans l\'onglet « Téléchargements et exports », une sauvegarde lancée et toujours pas terminée après ce délai est signalée comme une erreur potentielle dans le processus, à la place du lien de téléchargement.';
$string['backup_potential_error'] = 'Erreur potentielle dans le processus';
$string['backup_error_actions'] = 'Que faire ?';
$string['relaunch_backup'] = 'Relancer la sauvegarde';
$string['manual_backup'] = 'Passer en sauvegarde manuelle';

// Backup split and backup popup.
$string['backupsplitthreshold'] = 'Poids maximal d\'une archive de sauvegarde (Mo)';
$string['backupsplitthreshold_margin_desc'] = 'Dans l\'onglet « Téléchargements et exports », la sauvegarde d\'un cours sans données utilisateurs est découpée par sections en plusieurs archives (part1_, part2_…) pour que chaque archive pèse moins de 98 % de ce poids : la marge de 2 % couvre les fichiers XML de la sauvegarde, que l\'estimation ne compte pas (245 Mo pour 250 Mo). Toute la banque de questions est dans la partie 1. 0 : pas de découpage.';
$string['backup_part_prefix'] = 'partie{$a}_';
$string['download_part'] = 'Partie {$a}';
$string['backup_popup_title'] = 'Sauvegarde de « {$a} »';
$string['backup_not_created'] = 'Aucune sauvegarde du cours « {$a} » n\'a été créée : voir le détail dans la fenêtre.';
$string['backup_step_size'] = 'Poids estimé de la sauvegarde (sans données utilisateurs) : <b>{$a->size}</b>. Poids maximal d\'une archive : {$a->threshold}.';
$string['backup_step_onearchive'] = 'Le cours est sauvegardé en une seule archive.';
$string['backup_step_part'] = 'Partie {$a->number} (environ {$a->size}) → {$a->file}';
$string['backup_step_questionbank'] = 'Banque de questions';
$string['backup_step_questionbank_detail'] = 'Banque de questions : {$a->categories} catégorie(s), {$a->questions} question(s)';
$string['backup_step_file'] = 'Fichier : {$a}';
$string['backup_step_background'] = 'La sauvegarde s\'effectue en arrière-plan avec les réglages de sauvegarde par défaut du site. Le lien de téléchargement apparaîtra dans le tableau une fois terminée.';
$string['backup_step_done'] = 'La sauvegarde est terminée. Vous pouvez la télécharger dans le tableau.';
$string['backup_step_restore'] = 'Pour restaurer le cours : restaurez la partie 1 dans un nouveau cours, puis les autres parties dans ce cours avec « Fusionner la sauvegarde avec ce cours ».';
$string['backup_error_questionbank_limit'] = 'La banque de questions avec le contenu commun à toutes les parties pèse {$a->size} : une archive doit peser moins de {$a->threshold}. Aucune sauvegarde n\'a été créée. Utilisez la <a href="{$a->link}">sauvegarde manuelle de tout le cours</a>.';
$string['backup_error_part'] = 'La sauvegarde de la partie {$a->number} n\'a pas pu être lancée ({$a->message}). La sauvegarde est incomplète : les parties déjà lancées sont marquées en échec. Relancez la sauvegarde, ou utilisez la sauvegarde manuelle.';
$string['backup_error_section_limit'] = 'La section « {$a->name} » avec le contenu commun à toutes les parties pèse {$a->size} : une archive doit peser moins de {$a->threshold}. Aucune sauvegarde n\'a été créée. Utilisez la <a href="{$a->link}">sauvegarde manuelle de tout le cours</a>.';
$string['table_backup_progress'] = 'Progression';
$string['backup_title_estimate'] = 'Estimation';
$string['backup_title_archive'] = 'Archive';
$string['backup_title_split'] = 'Découpage en {$a} archives';
$string['backup_title_launch'] = 'Lancement';
$string['backup_title_restore'] = 'Restauration';
$string['backup_title_error'] = 'Sauvegarde impossible';

// Sauvegarde avec une archive par section.
$string['backup_mode_auto'] = 'Archives restaurables (découpage automatique)';
$string['backup_mode_section'] = 'Une archive par section';
$string['backup_section_prefix'] = 'section{$a}_';
$string['download_section'] = 'Section {$a}';
$string['backup_title_bysection'] = 'Une archive par section : {$a} archive(s)';
$string['backup_step_section_part'] = '{$a->name} (environ {$a->size}) → {$a->file}';
$string['backup_step_restore_bysection'] = 'Pour restaurer le cours : restaurez l\'archive de la section 0 dans un nouveau cours, puis les autres archives dans ce cours avec « Fusionner la sauvegarde avec ce cours ». Les sections sans activité n\'ont pas d\'archive.';
$string['backup_error_bysection_limit'] = 'L\'archive de la section « {$a->name} » pèserait {$a->size} : une archive doit peser moins de {$a->threshold}. La sauvegarde automatique est impossible en raison de la taille de la sauvegarde, et aucune sauvegarde n\'a été créée. Faites la sauvegarde vous-même avec la <a href="{$a->link}">sauvegarde manuelle du cours</a>.';

// File aliases converted into real files (alias_files.php, "Downloads and exports" tab).
$string['coursemanager:convertaliases'] = 'Convertir les alias de fichiers d\'un cours en vrais fichiers';
$string['table_alias'] = 'Alias';
$string['table_alias_help'] = 'Fichiers intégrés au cours par alias, qui seraient potentiellement supprimés lors d\'une restauration sur une autre plateforme. Cliquez sur « Corriger » pour les transformer en vrais fichiers.';
$string['enablecolumnalias'] = 'Colonne « Alias »';
$string['enablecolumnalias_desc'] = 'Affiche, en deuxième colonne de l\'onglet « Téléchargements et exports », le nombre d\'alias de fichiers qu\'une sauvegarde sans données utilisateurs perdrait (compté par la tâche nocturne sur le contenu des cours), avec un lien vers la page du cours qui les convertit en vrais fichiers.';
$string['aliasmaxrows'] = 'Fichiers listés sur la page des alias';
$string['aliasmaxrows_desc'] = 'Nombre maximal de fichiers listés sur la page des alias d\'un cours. Tous les alias sont convertis malgré tout.';
$string['alias_notchecked'] = 'Pas encore vérifié';
$string['alias_none'] = 'Aucun alias';
$string['alias_count'] = '{$a} alias';
$string['alias_fix'] = 'Corriger';
$string['alias_type_image'] = 'Image';
$string['alias_type_h5p'] = 'H5P';
$string['alias_type_file'] = 'Fichier';
$string['alias_summary_types'] = 'Images : {$a->type_image}, paquets H5P : {$a->type_h5p}, autres fichiers : {$a->type_file}.';
$string['alias_privacy_path'] = 'Alias de fichiers convertis en vrais fichiers';
$string['privacy:metadata:arun'] = 'Conversions d\'alias de fichiers en vrais fichiers, avec l\'utilisateur qui les a lancées.';
$string['privacy:metadata:arun:courseid'] = 'Le cours dans lequel la conversion a été lancée.';
$string['privacy:metadata:arun:timecreated'] = 'La date de la conversion.';
$string['privacy:metadata:arun:userid'] = 'L\'utilisateur qui a lancé la conversion.';
$string['alias_area_activity'] = 'Consignes de l\'activité';
$string['alias_area_chapter'] = 'Chapitre du livre';
$string['alias_area_conclusion'] = 'Conclusion';
$string['alias_area_content'] = 'Contenu';
$string['alias_area_entry'] = 'Article du glossaire';
$string['alias_area_feedback'] = 'Feedback';
$string['alias_area_instructauthors'] = 'Instructions pour la remise';
$string['alias_area_instructreviewers'] = 'Instructions pour l\'évaluation';
$string['alias_area_intro'] = 'Description';
$string['alias_area_introattachment'] = 'Fichiers complémentaires de l\'activité';
$string['alias_area_legacy'] = 'Anciens fichiers du cours';
$string['alias_area_overviewfiles'] = 'Image du cours';
$string['alias_area_page_answers'] = 'Réponse de la leçon';
$string['alias_area_page_contents'] = 'Page de la leçon';
$string['alias_area_page_responses'] = 'Réaction de la leçon';
$string['alias_area_post'] = 'Message de forum';
$string['alias_area_summary'] = 'Résumé du cours';
$string['alias_col_aliases'] = 'Fichiers';
$string['alias_col_file'] = 'Fichier';
$string['alias_col_origin'] = 'Origine';
$string['alias_col_scope'] = 'Portée';
$string['alias_col_source'] = 'Source de l\'alias';
$string['alias_col_state'] = 'Après restauration';
$string['alias_col_status'] = 'État';
$string['alias_col_user'] = 'Par';
$string['alias_confirmconvert'] = 'Remplacer les {$a} alias qui seraient perdus par de vraies copies des fichiers ? Aucun texte n\'est à modifier et l\'opération peut être annulée depuis cette page.';
$string['alias_confirmconvertall'] = 'Remplacer les {$a} alias de ce cours par de vraies copies des fichiers ? Aucun texte n\'est à modifier et l\'opération peut être annulée depuis cette page.';
$string['alias_confirmundo'] = 'Retransformer en alias les fichiers convertis lors de cette opération ? Les fichiers modifiés depuis la conversion ne seront pas touchés.';
$string['alias_contextdeleted'] = 'contexte supprimé';
$string['alias_convert_all'] = 'Convertir les {$a} alias';
$string['alias_convert_lost'] = 'Convertir les {$a} alias qui seraient perdus';
$string['alias_converted'] = 'Terminé : {$a->aliases} alias converti(s) en vrais fichiers, {$a->failures} échec(s).';
$string['alias_err_notalias'] = 'n\'est plus un alias';
$string['alias_err_unreadable'] = 'contenu introuvable dans le stockage des fichiers';
$string['alias_history'] = 'Historique';
$string['alias_intro'] = '<p>Un fichier inséré en « alias » (un lien vers un fichier stocké ailleurs sur la plateforme : image, paquet H5P ou tout autre fichier) n\'est pas copié dans le cours. Quand le cours (MBZ) est restauré sur une autre plateforme, le lien est cassé et le fichier n\'est pas restauré, sauf si son fichier source se trouve dans la même sauvegarde, ou bien dans la banque de contenu du cours (concerne H5P).</p><p>Cette page liste les alias présents dans le cours et les remplace par de vraies copies, au même endroit et sous le même nom. En fonction des cas, vous pourrez choisir de convertir uniquement les alias pointant vers des ressources externes au cours, ou de convertir tous les alias présents dans le cours.</p>';
$string['alias_kind_broken'] = 'Référence illisible';
$string['alias_kind_external'] = 'Dépôt externe : {$a}';
$string['alias_kind_private'] = 'Fichiers privés d\'un utilisateur';
$string['alias_menuentry'] = 'Vérifier les alias de fichiers (migration)';
$string['alias_missingsource_help'] = '{$a} alias pointent vers un fichier source supprimé. Ils peuvent quand même être convertis : la copie garde le dernier contenu connu.';
$string['alias_morerows'] = '{$a} fichier(s) ne sont pas affichés. Ils sont aussi convertis.';
$string['alias_n_aliases'] = '{$a} fichier(s)';
$string['alias_n_lost'] = '{$a} perdu(s)';
$string['alias_noalias'] = 'Aucun alias dans ce cours : rien à convertir.';
$string['alias_nohistory'] = 'Aucune conversion pour le moment.';
$string['alias_origin_cli'] = 'Ligne de commande';
$string['alias_origin_web'] = 'Web';
$string['alias_repo_contentbank'] = 'Banque de contenu';
$string['alias_repo_coursefiles'] = 'Anciens fichiers du cours';
$string['alias_repo_local'] = 'Fichiers du serveur';
$string['alias_repo_unknown'] = 'dépôt inconnu';
$string['alias_reverted'] = 'Annulée';
$string['alias_scope_all'] = 'Tous les alias';
$string['alias_scope_lost'] = 'Alias qui seraient perdus';
$string['alias_sourcemissing'] = 'source supprimée';
$string['alias_state_lost'] = 'Perdu';
$string['alias_state_ok'] = 'Restauré';
$string['alias_status_done'] = 'Effectuée';
$string['alias_summary'] = '{$a->total} alias trouvé(s) dans ce cours : {$a->lost} ne seraient PAS restaurés sur une autre plateforme depuis une sauvegarde (mbz), {$a->internal} seraient restaurés car leur source est dans ce cours.';
$string['alias_undo'] = 'Annuler';
$string['alias_undone'] = 'Annulation : {$a->restored} fichier(s) retransformé(s) en alias, {$a->conflicts} modifié(s) depuis la conversion (laissé(s) tel(s) quel(s)).';
$string['alias_where_block'] = 'Bloc';
$string['alias_where_course'] = 'Cours (résumé, fichiers du cours)';
$string['alias_where_question'] = 'Question : {$a}';
$string['alias_where_questionother'] = 'Banque de questions ({$a})';
$string['alias_where_section'] = 'Section : {$a}';
$string['alias_where_unknown'] = 'Emplacement inconnu';

// Downloads and exports tab : checks before exporting a course.
$string['destpfpluginsspecs'] = 'Plugins absents de la plateforme de destination';
$string['destpfpluginsspecs_desc'] = 'Un plugin par ligne : son nom frankenstyle, puis « | », puis le nom affiché aux enseignants. Exemple :<br><code>block_sharing_cart | Panier de partage</code><br><code>qtype_wq | Questions Wiris</code><br>Types pris en charge : activités (<code>mod_</code>), blocs (<code>block_</code>), types de questions (<code>qtype_</code>) et formats de cours (<code>format_</code>). Quand ce champ est rempli, l\'onglet « Téléchargements et exports » invite les enseignants à vérifier ces plugins et affiche la colonne « Pertes potentielles ».';
$string['destpfpluginsinfo'] = 'Plugins de la plateforme de destination';
$string['destpfpluginsinfo_desc'] = 'Déclarez ci-dessous les plugins qui ne sont pas installés sur la plateforme où les cours seront restaurés. Chaque plugin est déclaré par son <b>nom frankenstyle</b>, indiqué sur sa fiche du répertoire des plugins Moodle (« Frankenstyle name », par exemple <code>block_sharing_cart</code>), suivi du nom que les enseignants comprendront.';
$string['enablecolumnlostactivities'] = 'Colonne « Pertes potentielles »';
$string['enablecolumnlostactivities_desc'] = 'Affiche, dans l\'onglet « Téléchargements et exports », les plugins déclarés absents de la plateforme de destination que chaque cours utilise, avec leur nombre d\'occurrences. Affichée seulement si des plugins sont déclarés.';
$string['table_lost_activities'] = 'Pertes potentielles';
$string['table_lost_activities_help'] = 'Activités, blocs, types de questions ou format de cours de ce cours qui ne sont pas disponibles sur la plateforme de destination, avec leur nombre d\'occurrences. Ils seront perdus lors de la restauration de la sauvegarde sur cette plateforme.';
$string['lostactivities_count'] = '{$a->name} ({$a->count})';
$string['lostactivities_error'] = 'Lignes non valides (attendu : nom frankenstyle d\'une activité, d\'un bloc, d\'un type de question ou d\'un format de cours, puis « | » et le nom affiché) : {$a}';
$string['lostactivities_errorline'] = 'ligne {$a->line} : « {$a->text} »';
$string['exports_intro'] = 'Ce tableau permet de procéder à quelques vérifications de base avant d\'exporter votre parcours.';
$string['exports_intro_alias'] = 'La présence d\'alias est testée et signalée. Vous devez corriger en cliquant sur le lien, au risque de perdre des données lors de la future restauration de votre mbz sur une autre plateforme.';
$string['exports_intro_wiris'] = 'Si vous avez utilisé des formules mathématiques à l\'aide de Wiris, vérifiez votre parcours et transformez vos formules en LaTeX.';
$string['exports_intro_plugins'] = 'Prenez connaissance des activités qui risquent de ne pas être présentes sur la plateforme de destination.';

// Wiris formulas converted into LaTeX (wiris_files.php, "Downloads and exports" tab).
$string['coursemanager:convertwiris'] = 'Convertir les formules Wiris d\'un cours en LaTeX';
$string['table_wiris'] = 'Wiris';
$string['table_wiris_status'] = 'Wiris';
$string['table_wiris_status_help'] = 'Résultat de la dernière vérification de la page Wiris du cours. Coche verte : il ne reste aucune formule Wiris (déjà converties en LaTeX, ou aucune). Croix rouge : des formules Wiris restent à convertir. La date est celle de la dernière vérification : les contenus ajoutés depuis ne sont pas pris en compte. « Vérifier » ou « Revérifier » ouvre la page Wiris du cours, qui vérifie le cours et met à jour cette colonne.';
$string['wiris_checked_on'] = 'Vérifié le {$a}';
$string['wiris_recheck'] = 'Revérifier';
$string['wiris_status_ok'] = 'Aucune formule Wiris restante';
$string['wiris_status_todo'] = 'Formules Wiris à convertir';
$string['enablecolumnwiris'] = 'Colonne « Wiris »';
$string['enablecolumnwiris_desc'] = 'Affiche, dans l\'onglet « Téléchargements et exports », un lien vers la page de chaque cours qui vérifie ses formules Wiris et les convertit en LaTeX. Rien n\'est vérifié à l\'affichage de l\'onglet.';
$string['wirismaxrows'] = 'Formules listées sur la page Wiris';
$string['wirismaxrows_desc'] = 'Nombre maximal de formules listées sur la page Wiris d\'un cours. Toutes les formules sont converties malgré tout.';
$string['wiris_check'] = 'Vérifier';
$string['wiris_privacy_path'] = 'Formules Wiris converties en LaTeX';
$string['privacy:metadata:wrun'] = 'Conversions de formules Wiris en LaTeX, avec l\'utilisateur qui les a lancées.';
$string['privacy:metadata:wrun:courseid'] = 'Le cours dans lequel la conversion a été lancée (0 pour les banques de questions hors des cours).';
$string['privacy:metadata:wrun:timecreated'] = 'La date de la conversion.';
$string['privacy:metadata:wrun:userid'] = 'L\'utilisateur qui a lancé la conversion.';
$string['privacy:metadata:wlog'] = 'Copies des textes modifiés par les conversions de formules Wiris, conservées pour pouvoir annuler une conversion. Il peut s\'agir de textes écrits par d\'autres utilisateurs, par exemple des étudiants (messages de forum, devoirs en ligne, commentaires de feedback, entrées de glossaire).';
$string['privacy:metadata:wlog:tablename'] = 'La table du texte modifié.';
$string['privacy:metadata:wlog:recordid'] = 'L\'enregistrement du texte modifié.';
$string['privacy:metadata:wlog:oldvalue'] = 'Le texte avant la conversion.';
$string['privacy:metadata:wlog:newvalue'] = 'Le texte après la conversion.';
$string['wiris_after'] = 'Après (LaTeX, affiché par MathJax)';
$string['wiris_before'] = 'Avant (Wiris)';
$string['wiris_category_unknown'] = 'Catégorie inconnue';
$string['wiris_col_formulas'] = 'Formules';
$string['wiris_col_origin'] = 'Origine';
$string['wiris_col_status'] = 'État';
$string['wiris_col_user'] = 'Par';
$string['wiris_confirmconvert'] = 'Convertir en LaTeX les {$a} formules Wiris de ce cours ? Les contenus d\'origine sont conservés et la conversion peut être annulée depuis cette page.';
$string['wiris_confirmundo'] = 'Rétablir les formules Wiris converties lors de cette opération ? Les contenus modifiés depuis la conversion ne seront pas touchés.';
$string['wiris_convert'] = 'Convertir les formules de ce cours';
$string['wiris_converted'] = 'Conversion terminée : {$a->formulas} formule(s) convertie(s) dans {$a->fields} texte(s), {$a->failures} laissée(s) telle(s) quelle(s).';
$string['wiris_error'] = 'Erreur';
$string['wiris_f_answertext'] = 'Appariement : réponse';
$string['wiris_f_assign_activity'] = 'Consignes de l\'activité';
$string['wiris_f_assignfeedback_comments_commenttext'] = 'Commentaire d\'évaluation';
$string['wiris_f_assignsubmission_onlinetext_onlinetext'] = 'Remise en ligne d\'un étudiant';
$string['wiris_f_block_instances_configdata'] = 'Contenu du bloc';
$string['wiris_f_book_chapters_content'] = 'Chapitre';
$string['wiris_f_correctfeedback'] = 'Feedback pour toute réponse correcte';
$string['wiris_f_course_sections_summary'] = 'Résumé de la section';
$string['wiris_f_course_summary'] = 'Résumé du cours';
$string['wiris_f_feedback_page_after_submit'] = 'Page affichée après l\'envoi';
$string['wiris_f_forum_posts_message'] = 'Message';
$string['wiris_f_glossary_entries_definition'] = 'Article';
$string['wiris_f_graderinfo'] = 'Informations pour les évaluateurs';
$string['wiris_f_incorrectfeedback'] = 'Feedback pour toute réponse incorrecte';
$string['wiris_f_intro'] = 'Description';
$string['wiris_f_label_intro'] = 'Texte';
$string['wiris_f_lesson_answers_answer'] = 'Réponse de la leçon';
$string['wiris_f_lesson_answers_response'] = 'Réaction à la réponse';
$string['wiris_f_lesson_pages_contents'] = 'Page de la leçon';
$string['wiris_f_page_content'] = 'Contenu de la page';
$string['wiris_f_partiallycorrectfeedback'] = 'Feedback pour toute réponse partiellement correcte';
$string['wiris_f_question_answers_answer'] = 'Réponse';
$string['wiris_f_question_answers_feedback'] = 'Feedback de la réponse';
$string['wiris_f_question_generalfeedback'] = 'Feedback général';
$string['wiris_f_question_hints_hint'] = 'Indice';
$string['wiris_f_question_questiontext'] = 'Énoncé';
$string['wiris_f_question_sub'] = 'Sous-question (Cloze)';
$string['wiris_f_questiontext'] = 'Appariement : élément';
$string['wiris_f_quiz_feedback_feedbacktext'] = 'Feedback global du test';
$string['wiris_f_responsetemplate'] = 'Modèle de réponse';
$string['wiris_f_specificfeedback'] = 'Feedback spécifique';
$string['wiris_f_workshop_conclusion'] = 'Conclusion';
$string['wiris_f_workshop_instructauthors'] = 'Consignes pour la remise';
$string['wiris_f_workshop_instructreviewers'] = 'Consignes pour l\'évaluation';
$string['wiris_failures'] = 'Formules qui n\'ont pas pu être converties';
$string['wiris_failures_help'] = 'Certaines formules n\'ont pas pu être converties (lignes en rouge, code Wiris abîmé). Elles sont laissées telles quelles : ressaisissez-les avec l\'éditeur d\'équations avant la désinstallation de Wiris.';
$string['wiris_field'] = 'Champ';
$string['wiris_fromannotation'] = 'LaTeX saisi par l\'enseignant';
$string['wiris_history'] = 'Conversions précédentes';
$string['wiris_intro'] = 'Cet outil réécrit en LaTeX les formules saisies avec Wiris/MathType dans ce cours. Elles sont ensuite affichées par MathJax et modifiables avec l\'éditeur d\'équations de Moodle. Sont traités : le résumé et les sections du cours, les activités (descriptions, pages, livres, leçons, glossaires, forums, devoirs, feedbacks des tests), les blocs HTML et les banques de questions du cours. Vérifiez l\'aperçu ci-dessous, puis lancez la conversion. Elle peut être annulée.';
$string['wiris_location'] = 'Emplacement';
$string['wiris_mathjaxdisabled'] = 'Le filtre MathJax n\'est pas activé sur ce site : les formules converties s\'afficheront en LaTeX brut tant qu\'un administrateur ne l\'aura pas activé (Administration du site > Plugins > Filtres > Gestion des filtres).';
$string['wiris_menuentry'] = 'Convertir les formules Wiris';
$string['wiris_moreformulas'] = '… et {$a} autre(s) formule(s) non affichée(s).';
$string['wiris_n_formulas'] = '{$a} formule(s)';
$string['wiris_n_questions'] = '{$a} question(s)';
$string['wiris_n_questions_formulas'] = '{$a->questions} question(s), {$a->formulas} formule(s)';
$string['wiris_n_toretype'] = '{$a} à ressaisir';
$string['wiris_nochange'] = 'Aucune formule Wiris trouvée dans ce cours.';
$string['wiris_nohistory'] = 'Aucune conversion n\'a encore été lancée dans ce cours.';
$string['wiris_none'] = 'Aucune formule Wiris dans cette partie.';
$string['wiris_notused'] = 'Utilisée dans aucun test du cours';
$string['wiris_notused_details'] = 'Formules des questions qui ne sont utilisées dans aucun test du cours (ou seulement en tirage aléatoire) :';
$string['wiris_origin_cli'] = 'Administrateur (ligne de commande)';
$string['wiris_origin_web'] = 'Page du cours';
$string['wiris_part_bank'] = 'Banque de questions';
$string['wiris_part_bank_help'] = 'Toutes les questions de la banque du cours et de ses tests qui contiennent des formules, par catégorie, avec les tests qui les utilisent. Les formules des questions déjà détaillées dans la partie 2 ne sont pas répétées.';
$string['wiris_part_content'] = 'Contenu du cours';
$string['wiris_part_content_help'] = 'Formules des sections, des zones texte et média, des ressources et des activités (hors questions), classées par section puis par activité.';
$string['wiris_part_quizzes'] = 'Questions des tests';
$string['wiris_part_quizzes_help'] = 'Questions utilisées dans les tests du cours, classées par section puis par test. Une question utilisée dans plusieurs tests apparaît sous chacun d\'eux. Les questions tirées au hasard ne figurent que dans la partie 3.';
$string['wiris_preview'] = 'Aperçu';
$string['wiris_reverted'] = 'Annulée';
$string['wiris_section_blocks'] = 'Blocs HTML';
$string['wiris_section_course'] = 'Présentation du cours';
$string['wiris_section_other'] = 'Autres contenus';
$string['wiris_status_done'] = 'Effectuée';
$string['wiris_summary'] = '{$a->formulas} formule(s) peuvent être convertie(s) dans {$a->fields} texte(s) (dont {$a->annotations} à partir du LaTeX saisi par l\'enseignant). {$a->failures} formule(s) ne peuvent pas être convertie(s) automatiquement.';
$string['wiris_toretype'] = 'À ressaisir';
$string['wiris_undo'] = 'Annuler';
$string['wiris_undone'] = 'Annulation terminée : {$a->restored} texte(s) rétabli(s). {$a->conflicts} texte(s) modifié(s) depuis la conversion n\'ont pas été touché(s).';
$string['wiris_usedin'] = 'Utilisée dans';
$string['wiris_version_n'] = 'version {$a}';
$string['wiris_where_block'] = 'Bloc HTML';
$string['wiris_where_course'] = 'Résumé du cours';
$string['wiris_where_question'] = 'Question n° {$a}';
$string['wiris_where_section'] = 'Section : {$a}';

// Downloads and exports tab : backup process marked done.
$string['coursemanager:markexportdone'] = 'Marquer le processus de sauvegarde d\'un cours comme terminé';
$string['table_backup_done'] = 'Sauvegarde terminée';
$string['table_backup_done_help'] = 'Cochez cette case lorsque vous avez téléchargé la sauvegarde du cours et que vous l\'avez vérifiée : le processus de sauvegarde du cours est alors terminé. L\'état est partagé par tous les enseignants du cours. Il est remis à zéro quand une nouvelle sauvegarde est lancée.';
$string['backup_filter_done'] = 'Terminée';
$string['backup_filter_todo'] = 'Non terminée';
$string['backup_done_privacy_path'] = 'Processus de sauvegarde marqué terminé';
$string['privacy:metadata:backupdone'] = 'État du processus de sauvegarde de chaque cours, défini dans l\'onglet « Téléchargements et exports ».';
$string['privacy:metadata:backupdone:userid'] = 'L\'identifiant de l\'utilisateur qui a défini l\'état en dernier.';
$string['privacy:metadata:backupdone:courseid'] = 'L\'identifiant du cours.';
$string['privacy:metadata:backupdone:timemodified'] = 'La date à laquelle l\'état a été défini en dernier.';

// Export and import of the settings in JSON (cli/config.php).
$string['configjson_categoryambiguous'] = 'Plusieurs catégories correspondent à {$a} : indiquez plutôt le numéro d\'identification de la catégorie.';
$string['configjson_categoryformat'] = 'La catégorie doit être indiquée sous la forme {"idnumber": "..."} ou {"path": "Catégorie / Sous-catégorie"}.';
$string['configjson_categoryidnotfound'] = 'La catégorie {$a} de ce réglage n\'existe plus sur ce site.';
$string['configjson_categorynotfound'] = 'Catégorie introuvable sur ce site : {$a}';
$string['configjson_cli_aborted'] = 'Erreurs trouvées : rien n\'a été écrit.';
$string['configjson_cli_applied'] = '{$a} réglage(s) modifié(s).';
$string['configjson_cli_cannotread'] = 'Impossible de lire le fichier {$a}.';
$string['configjson_cli_cannotwrite'] = 'Impossible d\'écrire le fichier {$a}.';
$string['configjson_cli_change'] = '{$a->name} : {$a->old} -> {$a->new}';
$string['configjson_cli_dryrun'] = 'Simulation : {$a} réglage(s) seraient modifiés, rien n\'a été écrit.';
$string['configjson_cli_error'] = 'Erreur : {$a}';
$string['configjson_cli_exported'] = 'Configuration écrite dans {$a}.';
$string['configjson_cli_fileexists'] = 'Le fichier {$a} existe déjà : utilisez --force pour le remplacer.';
$string['configjson_cli_help'] = 'Exporte ou importe les réglages de Course Manager en JSON.

Les rôles sont écrits avec leur nom abrégé, et la catégorie corbeille avec son numéro d\'identification s\'il existe,
sinon avec son chemin (« Catégorie / Sous-catégorie »), pour pouvoir appliquer une configuration à d\'autres sites.
Un import peut ne contenir que certains réglages : les autres ne sont pas modifiés. Toutes les valeurs sont d\'abord
vérifiées : si l\'une est incorrecte, rien n\'est écrit. Chaque modification est inscrite dans le rapport des
modifications de configuration.

Options :
-e, --export         Exporte la configuration (sur la sortie standard, ou dans --file)
-f, --file=CHEMIN    Fichier dans lequel écrire l\'export
    --force          Avec --file : remplace un fichier existant
-i, --import=CHEMIN  Importe la configuration d\'un fichier JSON
-n, --dry-run        Avec --import : affiche les modifications sans les écrire
-h, --help           Affiche cette aide

Codes de retour : 0 succès, 1 erreur, 2 options incorrectes.

Exemples :
$ sudo -u www-data php report/coursemanager/cli/config.php --export --file=/tmp/coursemanager.json
$ sudo -u www-data php report/coursemanager/cli/config.php --import=/tmp/correctif.json --dry-run
$ sudo -u www-data php report/coursemanager/cli/config.php --import=/tmp/correctif.json

Exemple de fichier qui corrige seulement la catégorie corbeille :
{"category_bin": {"path": "Archives / Corbeille"}}';
$string['configjson_cli_invalidjson'] = 'JSON incorrect : {$a}';
$string['configjson_cli_nochange'] = 'Aucun réglage à modifier.';
$string['configjson_cli_partial'] = 'Erreurs pendant l\'écriture : {$a} réglage(s) ont été écrits, vérifiez la configuration.';
$string['configjson_cli_warning'] = 'Attention : {$a}';
$string['configjson_cli_wrongoptions'] = 'Utilisez soit --export, soit --import=CHEMIN.';
$string['configjson_invalidchoice'] = 'Valeur non autorisée : {$a}';
$string['configjson_notalist'] = 'Une liste de valeurs est attendue.';
$string['configjson_notavalue'] = 'Une seule valeur est attendue.';
$string['configjson_roleidnotfound'] = 'Le rôle {$a} de ce réglage n\'existe plus sur ce site.';
$string['configjson_rolenotfound'] = 'Rôle introuvable sur ce site : {$a}';
$string['configjson_unknownsetting'] = 'Réglage inconnu ignoré : {$a}';
$string['configjson_wrongplugin'] = 'Ce fichier est la configuration d\'un autre plugin : {$a}';
$string['configjson_settings_heading'] = 'Export et import de cette configuration (ligne de commande)';
$string['configjson_settings_doc'] = '<p>Les réglages de cette page peuvent être exportés dans un fichier JSON et importés sur d\'autres sites avec le script en ligne de commande <code>report/coursemanager/cli/config.php</code>, par exemple pour copier une configuration sur des sites identiques, ou pour corriger un réglage erroné (comme la catégorie corbeille) sur de nombreux sites à la fois.</p>
<p>Lancez le script depuis le répertoire de Moodle (le répertoire <code>public</code> depuis Moodle 5.1), avec l\'utilisateur du serveur web :</p>
<pre>sudo -u www-data php report/coursemanager/cli/config.php --help</pre>
<p>Le script s\'arrête s\'il est lancé par un autre utilisateur que le propriétaire du répertoire de données de Moodle : lancé en root, par exemple, il créerait des fichiers de cache illisibles par le serveur web, et le site tomberait en erreur 500.</p>
<p><strong>Options</strong></p>
<ul>
<li><code>--export</code> : écrit toute la configuration en JSON, à l\'écran ou, avec <code>--file=CHEMIN</code>, dans un fichier.</li>
<li><code>--import=CHEMIN</code> : applique un fichier JSON.</li>
<li><code>--dry-run</code> : avec <code>--import</code>, liste les modifications (ancienne valeur -&gt; nouvelle valeur) sans rien écrire.</li>
</ul>
<p><strong>Exemples</strong></p>
<pre>sudo -u www-data php report/coursemanager/cli/config.php --export --file=/tmp/coursemanager.json
sudo -u www-data php report/coursemanager/cli/config.php --import=/tmp/correctif.json --dry-run
sudo -u www-data php report/coursemanager/cli/config.php --import=/tmp/correctif.json</pre>
<p><strong>Fichier JSON</strong></p>
<ul>
<li>Un import peut ne contenir que certains réglages : les autres ne sont pas modifiés. Fichier qui corrige seulement la catégorie corbeille :
<pre>{"category_bin": {"path": "Archives / Corbeille"}}</pre></li>
<li>Les noms des réglages sont ceux affichés sous chaque réglage de cette page (sans « report_coursemanager | »). Le plus simple pour connaître le format est d\'exporter la configuration d\'un site.</li>
<li>Les identifiants ne sont pas les mêmes d\'un site à l\'autre : les rôles sont indiqués par leur nom abrégé (<code>"editingteacher"</code>, <code>"student"</code>...), et la catégorie corbeille par son numéro d\'identification <code>{"idnumber": "CORBEILLE"}</code> ou par son chemin <code>{"path": "Catégorie / Sous-catégorie"}</code>, tel qu\'il apparaît dans la liste de cette page. Chaque site retrouve ses propres identifiants.</li>
<li>Les cases à cocher prennent <code>"1"</code> (cochée) ou <code>"0"</code>.</li>
</ul>
<p><strong>Vérifications</strong></p>
<ul>
<li>Toutes les valeurs sont vérifiées comme dans cette page avant toute écriture. Si une seule est incorrecte (rôle ou catégorie introuvable, chemin correspondant à plusieurs catégories, valeur non autorisée), rien n\'est écrit.</li>
<li>Chaque modification est inscrite dans Rapports &gt; Modifications de configuration.</li>
<li>Les réglages inconnus sont signalés et ignorés.</li>
<li>Codes de retour, pour les scripts : 0 succès, 1 erreur, 2 options incorrectes.</li>
</ul>
<p><strong>Plusieurs sites</strong> : par exemple, avec un répertoire Moodle par site :</p>
<pre>for dir in /var/www/moodle-*/; do
  sudo -u www-data php "$dir/report/coursemanager/cli/config.php" --import=/tmp/correctif.json || echo "Échec : $dir"
done</pre>
<p>Lancez-le d\'abord avec <code>--dry-run</code> pour vérifier ce qui changera sur chaque site.</p>';
