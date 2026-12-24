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

namespace mod_findatime\output;

use core_table\flexible_table;
use html_writer;

/**
 * The teacher overview's table: one row per group, sortable by name, response rate and meeting time.
 *
 * @package    mod_findatime
 * @copyright  2026 Adam Jenkins <adam@wisecat.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class overview_table extends flexible_table {
    /**
     * The table's HTML.
     *
     * @param array $rows Rows built by overview_report.
     * @param bool $usesgroups Whether the activity works with groups.
     * @param \moodle_url $baseurl The page the sorting links open.
     * @return string
     */
    public static function html(array $rows, bool $usesgroups, \moodle_url $baseurl): string {
        $table = new self('mod_findatime_overview');
        $table->define_baseurl($baseurl);
        $table->define_columns(['groupname', 'responses', 'meeting', 'actions']);
        $table->define_headers([
            $usesgroups ? get_string('group') : get_string('participants'),
            get_string('responses', 'findatime'),
            get_string('meeting', 'findatime'),
            html_writer::span(get_string('actions'), 'mod-findatime-sr'),
        ]);
        $table->define_header_column('groupname');
        $table->sortable(true, 'groupname');
        $table->no_sorting('actions');
        $table->collapsible(false);
        $table->pageable(false);
        $table->set_attribute('class', 'generaltable');
        // Core fills a table up to its page size with empty rows.
        $table->pagesize = count($rows);

        ob_start();
        try {
            $table->setup();
            foreach ($table->sort_rows($rows) as $row) {
                $table->add_data_keyed($table->cells($row));
            }
            $table->finish_output();
        } finally {
            $html = ob_get_clean();
        }
        return $html;
    }

    /**
     * Sort the rows by the columns the user chose. Groups without a confirmed meeting come last in either direction.
     *
     * @param array $rows Rows.
     * @return array
     */
    private function sort_rows(array $rows): array {
        $rows = array_values($rows);
        $names = array_column($rows, 'groupname');
        \core_collator::asort($names, \core_collator::SORT_NATURAL);
        foreach (array_keys($names) as $rank => $index) {
            $rows[$index]['rank'] = $rank;
        }
        $columns = $this->get_sort_columns();
        $keys = ['groupname' => 'rank', 'responses' => 'rate', 'meeting' => 'timestart'];
        usort($rows, function (array $a, array $b) use ($columns, $keys): int {
            foreach ($columns as $column => $direction) {
                $first = $a[$keys[$column]];
                $second = $b[$keys[$column]];
                if ($column === 'meeting' && (!$first || !$second)) {
                    $order = (int)!$first <=> (int)!$second;
                } else {
                    $order = $first <=> $second;
                    $order = (int)$direction === SORT_DESC ? -$order : $order;
                }
                if ($order !== 0) {
                    return $order;
                }
            }
            return 0;
        });
        return $rows;
    }

    /**
     * One group's cells.
     *
     * @param array $row Row.
     * @return array column => HTML.
     */
    private function cells(array $row): array {
        $rate = (int)$row['rate'];
        $bar = html_writer::div($rate . '%', 'progress-bar bg-success', ['style' => 'width: ' . $rate . '%']);
        $progress = html_writer::div($bar, 'progress mt-1 mod-findatime-rate', [
            'role' => 'progressbar',
            'aria-label' => get_string('responserate', 'findatime'),
            'aria-valuenow' => $rate,
            'aria-valuemin' => 0,
            'aria-valuemax' => 100,
        ]);
        $counts = ['responded' => $row['responded'], 'members' => $row['members']];
        return [
            'groupname' => s($row['groupname']),
            'responses' => get_string('respondedcount', 'findatime', $counts) . $progress,
            'meeting' => $this->meeting_cell($row),
            'actions' => html_writer::link(
                $row['viewurl'],
                get_string('viewgroup', 'findatime') . html_writer::span(': ' . s($row['groupname']), 'mod-findatime-sr')
            ),
        ];
    }

    /**
     * The meeting cell: the confirmed meeting, or why there is none.
     *
     * @param array $row Row.
     * @return string HTML.
     */
    private function meeting_cell(array $row): string {
        if ($row['cancelled']) {
            return get_string('meetingcancelled', 'findatime');
        }
        if ($row['noavailability']) {
            return get_string('autoconfirmnone', 'findatime');
        }
        if (!$row['confirmed']) {
            return get_string('notconfirmed', 'findatime');
        }
        $html = html_writer::div(html_writer::tag('strong', s($row['meetingtime'])));
        if ($row['location'] !== '') {
            // Formatted by overview_report with format_text().
            $html .= html_writer::div($row['location']);
        }
        $by = $row['auto'] ? get_string('confirmedautomatically', 'findatime')
            : get_string('confirmedby', 'findatime', s($row['confirmedby']));
        return $html . html_writer::div($by, 'small');
    }
}
