<?php
/**
 * Elgg Entity Lists plugin
 * @package entity_lists
 */

use Elgg\Exceptions\Http\PageNotFoundException;
use EntityLists\DataTableQuery;
use EntityLists\EntityListsOptions;

if (!EntityListsOptions::isUserEnabled()) {
    throw new PageNotFoundException();
}

$page = DataTableQuery::fetch(['type' => 'user']);
$entities = $page['entities'];

$dt_data = [];
if ($entities) {    
    foreach ($entities as $e) {
        $dt_data_tmp = [];
        
        // datatable 
        $dt_data_tmp['id'] = $e->getGUID();
        $dt_data_tmp['name'] = elgg_view('output/url', array(
            'href' => $e->getURL(),
            'text' => $e->name,
            'title' => elgg_echo('entity_lists:admin:elgg_objects:view_entity'),
            'is_trusted' => true,
        )); 
        $dt_data_tmp['username'] = elgg_view('output/url', array(
            'href' => $e->getURL(),
            'text' => $e->username,
            'title' => elgg_echo('entity_lists:admin:elgg_objects:view_entity'),
            'is_trusted' => true,
        )); 
        
        $dt_data_tmp['email'] = $e->email;
        $dt_data_tmp['created'] = date("r", $e->time_created);
        $dt_data_tmp['updated'] = date("r", $e->time_updated);
        // users are not deleted by entity/delete, and admins cannot delete themselves
        $dt_data_tmp['actions'] = $e->guid === elgg_get_logged_in_user_guid() ? '' : elgg_view('output/url', array(
            'href' => "action/admin/user/delete?guid={$e->getGUID()}",
            'text' => elgg_view_icon('remove'),
            'title' => elgg_echo('delete:this'),
            'is_action' => true,
            'data-confirm' => elgg_echo('entity_lists:admin:user:delete:confirm'),
        ));

        array_push($dt_data, $dt_data_tmp);       
    }
} 

$result = [
    'draw' => $page['draw'],
    'recordsTotal' => $page['recordsTotal'],
    'recordsFiltered' => $page['recordsFiltered'],
    'data' => $dt_data,
];

// release variables
unset($entities);

echo json_encode($result);
exit;
