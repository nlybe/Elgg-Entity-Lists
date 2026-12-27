<?php
/**
 * Elgg Entity Lists plugin
 * @package entity_lists
 */

namespace EntityLists;

use Elgg\Database\Clauses\EntitySortByClause;
use Elgg\Database\Clauses\OrderByClause;
use Elgg\Database\QueryBuilder;

/**
 * Handles the server-side processing parameters sent by DataTables
 */
class DataTableQuery {

    /**
     * Sortable columns which map to an attribute or metadata of the listed entity
     */
    const SORT_PROPERTIES = [
        'id' => 'guid',
        'name' => 'name',
        'username' => 'username',
        'email' => 'email',
        'title' => 'title',
        'access' => 'access_id',
        'created' => 'time_created',
        'updated' => 'time_updated',
    ];

    /**
     * Sortable columns which sort by the name of a related entity
     */
    const SORT_RELATED = [
        'owner' => 'owner_guid',
        'container' => 'container_guid',
    ];

    /**
     * Get the requested page of entities along with the totals
     *
     * @param array $options base options for elgg_get_entities()
     *
     * @return array with keys 'draw', 'recordsTotal', 'recordsFiltered' and 'entities'
     */
    public static function fetch(array $options): array {
        $total = elgg_count_entities($options);
        $filtered = $total;

        $search = get_input('search');
        $query = is_array($search) ? (string) elgg_extract('value', $search) : '';
        if ($query !== '') {
            // subquery instead of a join, so each entity is matched only once
            $options['wheres'][] = function (QueryBuilder $qb, $alias) use ($query) {
                $sub = $qb->subquery('metadata', 'smd');
                $sub->select('smd.entity_guid')
                    ->where($qb->compare('smd.value', 'like', "%{$query}%", ELGG_VALUE_STRING));

                return $qb->compare("{$alias}.guid", 'in', $sub->getSQL());
            };
            $filtered = elgg_count_entities($options);
        }

        $order_by = self::getOrderBy();
        if ($order_by) {
            $options['order_by'] = $order_by;
        }

        // DataTables sends -1 for all entries, which is 0 (no limit) for Elgg
        $options['limit'] = max((int) get_input('length', elgg_get_config('default_limit')), 0);
        $options['offset'] = max((int) get_input('start', 0), 0);

        return [
            'draw' => (int) get_input('draw', 1),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'entities' => elgg_get_entities($options),
        ];
    }

    /**
     * Convert the DataTables ordering parameters to an order by clause
     *
     * @return OrderByClause|null
     */
    protected static function getOrderBy(): ?OrderByClause {
        $order = get_input('order');
        $columns = get_input('columns');
        if (!isset($order[0]['column']) || !is_array($columns)) {
            return null;
        }

        $column = $columns[(int) $order[0]['column']]['data'] ?? '';
        $direction = ($order[0]['dir'] ?? '') === 'desc' ? 'desc' : 'asc';

        if (isset(self::SORT_PROPERTIES[$column])) {
            $clause = new EntitySortByClause();
            $clause->property = self::SORT_PROPERTIES[$column];
            $clause->direction = $direction;
            $clause->join_type = 'left';

            return $clause;
        }

        if (isset(self::SORT_RELATED[$column])) {
            $guid_column = self::SORT_RELATED[$column];

            return new OrderByClause(function (QueryBuilder $qb, $alias) use ($guid_column) {
                $md_alias = $qb->joinMetadataTable($alias, $guid_column, 'name', 'left');

                return "{$md_alias}.value";
            }, $direction);
        }

        return null;
    }
}
