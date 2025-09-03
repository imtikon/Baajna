<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Layout library extension Class.
 * @pupose	 Create User Role Wise Priviliges
 * 		
 * @filesource   \app\libraries\User_role_wise_privilliages.php	
 * @package      Baajna 
 * @version      $Revision: 1 $
 * @author       $Md. Rokibul Hasan $	
 */
class Role_wise_privileges {

    function generate_role_data() {
        $a = array();

        $a['Album']['Album']['name'] = 'Album';
        $a['Album']['Album']['function']['index']['name'] = 'View';
        $a['Album']['Album']['function']['add']['name'] = 'Add';
        $a['Album']['Album']['function']['edit']['name'] = 'Edit';
        $a['Album']['Album']['function']['delete']['name'] = 'Delete';
        $a['Album']['Album']['function']['set_active_or_inactive']['name'] = 'Status';

        $a['Artist']['Artist']['name'] = 'Artist';
        $a['Artist']['Artist']['function']['index']['name'] = 'View';
        $a['Artist']['Artist']['function']['set_or_unset_top_artist']['name'] = 'Status';

        $a['Royalty_holder']['Royalty_holder']['name'] = 'Royalty holder';
        $a['Royalty_holder']['Royalty_holder']['function']['index']['name'] = 'View';
        $a['Royalty_holder']['Royalty_holder']['function']['add']['name'] = 'Add';
        $a['Royalty_holder']['Royalty_holder']['function']['edit']['name'] = 'Edit';
        $a['Royalty_holder']['Royalty_holder']['function']['delete']['name'] = 'Delete';
        $a['Royalty_holder']['Royalty_holder']['function']['set_active_or_inactive']['name'] = 'Status';



        $a['Song']['Song']['name'] = 'Song';
        $a['Song']['Song']['function']['index']['name'] = 'View';
        $a['Song']['Song']['function']['add']['name'] = 'Add';
        $a['Song']['Song']['function']['edit']['name'] = 'Edit';
        $a['Song']['Song']['function']['delete']['name'] = 'Delete';
        $a['Song']['Song']['function']['set_active_or_inactive']['name'] = 'Status';

        $a['Genre']['Genre']['name'] = 'Genre';
        $a['Genre']['Genre']['function']['index']['name'] = 'View';
        $a['Genre']['Genre']['function']['add']['name'] = 'Add';
        $a['Genre']['Genre']['function']['edit']['name'] = 'Edit';
        $a['Genre']['Genre']['function']['delete']['name'] = 'Delete';
        $a['Genre']['Genre']['function']['set_active_or_inactive']['name'] = 'Status';

        $a['Sub_genre']['Sub_genre']['name'] = 'Sub_genre';
        $a['Sub_genre']['Sub_genre']['function']['index']['name'] = 'View';
        $a['Sub_genre']['Sub_genre']['function']['add']['name'] = 'Add';
        $a['Sub_genre']['Sub_genre']['function']['edit']['name'] = 'Edit';
        $a['Sub_genre']['Sub_genre']['function']['delete']['name'] = 'Delete';
        $a['Sub_genre']['Sub_genre']['function']['set_active_or_inactive']['name'] = 'Status';

        $a['User']['User']['name'] = 'User';
        $a['User']['User']['function']['index']['name'] = 'View';
        $a['User']['User']['function']['add']['name'] = 'Add';
        $a['User']['User']['function']['edit']['name'] = 'Edit';
        $a['User']['User']['function']['delete']['name'] = 'Delete';
        $a['User']['User']['function']['set_active_or_inactive']['name'] = 'Status';

//        $a['User_role']['User_role']['name'] = 'User_role';
//        $a['User_role']['User_role']['function']['index']['name'] = 'View';
//        $a['User_role']['User_role']['function']['add']['name'] = 'Add';
//        $a['User_role']['User_role']['function']['edit']['name'] = 'Edit';
//        $a['User_role']['User_role']['function']['delete']['name'] = 'Delete';
//        $a['User_role']['User_role']['function']['set_active_or_inactive']['name'] = 'Status';

        return $a;
    }

}
