<?php
/**
 * Elgg Entity Lists plugin
 * @package entity_lists
 */

use Elgg\Exceptions\Http\PageNotFoundException;
use EntityLists\DataTableQuery;
use EntityLists\EntityListsOptions;

$subtype = elgg_extract('subtype', $vars, '');
if (!in_array($subtype, EntityListsOptions::getEnabledEntities())) {
    throw new PageNotFoundException();
}

$page = DataTableQuery::fetch(['type' => 'object', 'subtype' => $subtype]);
$entities = $page['entities'];

$dt_data = [];
if ($entities) {
    
    foreach ($entities as $e) {
        $dt_data_tmp = [];
        $owner = get_entity($e->owner_guid);
        $container = get_entity($e->container_guid);
        
        // datatable 
        $dt_data_tmp['id'] = $e->getGUID();
        $dt_data_tmp['title'] = elgg_view('output/url', array(
            'href' => $e->getURL(),
            'text' => $e->title,
            'title' => elgg_echo('entity_lists:admin:elgg_objects:view_entity'),
            'is_trusted' => true,
        )); 
        $dt_data_tmp['owner'] = $owner ? elgg_view('output/url', array(
            'href' => $owner->getURL(),
            'text' => $owner->getDisplayName(),
            'title' => elgg_echo('entity_lists:admin:elgg_objects:view_owner'),
            'is_trusted' => true,
        )) : '';
        $dt_data_tmp['container'] = $container ? elgg_view('output/url', array(
            'href' => $container->getURL(),
            'text' => $container->getDisplayName(),
            'title' => elgg_echo('entity_lists:admin:elgg_objects:view_container'),
            'is_trusted' => true,
        )) : '';
        
        $dt_data_tmp['access'] = $e->access_id;
        $dt_data_tmp['created'] = date("r", $e->time_created);
        $dt_data_tmp['updated'] = date("r", $e->time_updated);
        $dt_data_tmp['actions'] = elgg_view('output/url', array(
            'href' => "action/entity/delete?guid={$e->getGUID()}",
            'text' => elgg_view_icon('remove'),
            'title' => elgg_echo('delete:this'),
            'is_action' => true,
            'data-confirm' => elgg_echo('deleteconfirm'),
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
