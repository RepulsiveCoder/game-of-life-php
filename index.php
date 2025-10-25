<?php

// Conway's Game of Life
// version 1.0.0.1
// Abdullah Ibne Alam
// 2014-11-19
// Coordinate system used here is row, col i.e. y, x not x, y;

// Must be run in command line interface (CLI) mode
// To run: php index.php [iterations] [delay in seconds] [rows] [cols]

if (php_sapi_name() != 'cli') {
    die('This script must be run in command line interface (CLI) mode.'.PHP_EOL);
}

$rows = $argc > 3 ? intval($argv[3]) : 20; // Number of Rows; // Number of Cells in Y Direction;
$cols = $argc > 4 ? intval($argv[4]) : 30; // Number of Columns; // Number of Cells in X Direction
$circuit = true;
$iteration = $argc > 1 ? $argv[1] : null;  // Number of Iterations; null for infinite
$delay = $argc > 2 ? (intval($argv[2]) * 1000) : 500000; // Delay in microseconds
define('MAX_ROWS', 500);
define('MAX_COLS', 500);

if ($rows < 1 || $rows > MAX_ROWS) {
    die('Rows must be between 1 and '.MAX_ROWS.'.'.PHP_EOL);
}

if ($cols < 1 || $cols > MAX_COLS) {
    die('Columns must be between 1 and '.MAX_COLS.'.'.PHP_EOL);
}

$points = array_fill(0, $rows, array_fill(0, $cols, 0));

$fills = [[0, 1], [1, 3], [2, 0], [2, 1], [2, 4], [2, 5], [2, 6]];
// $fills = [[0, 1], [1, 2], [2, 0], [2, 1], [2, 2]];

$relativesPoints = [
    [5, 15],
    [10, 15],
    [15, 15],
    [0, 0],
    [5, 4],
    [10, 8],
    [15, 12],
    [0, 25],
    [5, 29],
    [15, 37],
];

foreach ($relativesPoints as $relative) {
    $points = fillPoints($points, $fills, $relative[0], $relative[1]);
}

echo draw($points, 0, true).PHP_EOL;

sleep(1);

if (is_null($iteration)) {
	$i = 1;
	while (true) {
		$points = gameoflife($points, $circuit);
		echo draw($points, $i++, true).PHP_EOL;
		usleep($delay);
	}
}

for ($i = 0; $i < $iteration; ++$i) {
	$points = gameoflife($points, $circuit);
	echo draw($points, $i+1, true).PHP_EOL;
	usleep($delay);
}


function gameoflife($points, $circuit = false) {
    if (is_array($points)) {
        $rows = count($points);
        $cols = count(reset($points));
        for ($i = 0; $i < $rows; ++$i) {
            for ($j = 0; $j < $cols; ++$j) {
                $npoints[$i][$j] = $points[$i][$j];
                $n = getNeighbourCount($i, $j, $points, $circuit);
                if ($points[$i][$j]) {
                    if ($n < 2) {
                        $npoints[$i][$j] = 0;
                    } else if ($n > 3) {
                        $npoints[$i][$j] = 0;
                    }
                } else {
                    if ($n == 3) {
                        $npoints[$i][$j] = 1;
                    }
                }
            }
        }
        return $npoints;
    }
}

function getNeighbourCount($row, $col, $points, $circuit = false) {
    $n = 0;
    if (is_array($points)) {
        $rows = count($points);
        $cols = count(reset($points));

        $irows = array($row);
        $icols = array($col);

        if ($row) {
            $irows[] = $row - 1;
        } else if ($circuit) {
            $irows[] = $rows - 1;
        }

        if ($col) {
            $icols[] = $col - 1;
        } else if ($circuit) {
            $icols[] = $cols - 1;
        }

        if ($row + 1 < $rows) {
            $irows[] = $row + 1;
        } else if ($circuit) {
            $irows[] = 0;
        }

        if ($col + 1 < $cols) {
            $icols[] = $col + 1;
        } else if ($circuit) {
            $icols[] = 0;
        }

        foreach ($irows as $irow) {
            foreach ($icols as $icol) {
                if ($irow != $row || $icol != $col) {
                    $n += $points[$irow][$icol];
                }
            }
        }
    }
    return $n;
}

function draw($points, $step = 0, $infodisp = false) {
    $out = '';
    $lives = 0;
    if (is_array($points)) {
        $rows = count($points);
        $cols = count(reset($points));
        for ($i = 0; $i < $rows; ++$i) {
            for ($j = 0; $j < $cols; ++$j) {
                $lives += $points[$i][$j];
				$out .= '['.($points[$i][$j] ? '+' : ' ').']';
			}
			$out .= PHP_EOL;
		}

        if ($infodisp) {
			$out .= sprintf('Step: %2d, Live Cells: %3d.', $step, $lives).PHP_EOL.PHP_EOL;
		}
	}
	return $out;
}

function fillPoints($points, $fills, $rowoffset = 0, $coloffset = 0, $fillchar = 1) {
    global $rows, $cols;
    foreach ($fills as $fill) {
        if ($fill[0] + $rowoffset < 0 || $fill[0] + $rowoffset >= $rows ||
            $fill[1] + $coloffset < 0 || $fill[1] + $coloffset >= $cols) {
            continue;
        }
        $points[$fill[0] + $rowoffset][$fill[1] + $coloffset] = $fillchar;
    }
    return $points;
}