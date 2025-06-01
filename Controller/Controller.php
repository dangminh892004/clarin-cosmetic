<?php

namespace Src\Controller;

abstract class Controller
{
    /**
     * Summary of filterAndSortData
     * @param array $data
     * @param string $searchTerm
     * @param string $sortBy
     * @param string $sortOrder
     * @param string[] $columns
     * @return array
     */
    public function filterAndSortData(array $data, string $searchTerm, string $sortBy, string $sortOrder, array $columns): array
    {
        // Filter data based on search term
        if (!empty($searchTerm)) {
            $data = array_filter(
                $data,
                function ($item) use ($columns, $searchTerm) {
                    foreach ($columns as $column) {
                        if (isset($item[$column]) && stripos($item[$column], $searchTerm) !== false) {
                            return true;
                        }

                        // If the column does not exist in the item, we skip it
                        if (!isset($item[$column])) {
                            continue;
                        }

                        // Check for role column
                        if ($column === "role" && stripos($item[$column] === 0 ? "Admin" : "User", $searchTerm) !== false) {
                            return true;
                        }

                        // Check for status column
                        if ($column === "status" && stripos($item[$column] === 0 ? "Inactive" : "Active", $searchTerm) !== false) {
                            return true;
                        }
                    }
                    return false;
                }
            );
        }

        // Sort data based on sortBy and sortOrder
        usort($data, function ($a, $b) use ($sortBy, $sortOrder) {
            if ($sortOrder === 'asc') {
                return $a[$sortBy] <=> $b[$sortBy]; // Spaceship operator for comparison
            } else if ($sortOrder === 'desc') {
                return $b[$sortBy] <=> $a[$sortBy];
            } else {
                return 0; // No sorting if sortOrder is not valid
            }
        });

        return array_values($data);
    }

    abstract public function get_validation_errors(array $data): array;
}
