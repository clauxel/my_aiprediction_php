# AI Prediction Forecast Score

How often do events assigned a 70% chance actually happen? Evaluate resolved binary forecasts from [AI Prediction](https://aiprediction.io/) or your own prediction log, locally in PHP 8.1–8.x.

```sh
composer require clauxel/aiprediction-forecast-score
```

```php
<?php
require 'vendor/autoload.php';
use AiPrediction\ForecastScore\Score;

$report = Score::evaluate([
    ['p' => 0.75, 'outcome' => 1],
    ['p' => 0.25, 'outcome' => 0],
], 2);
echo $report['brier']; // 0.0625
echo $report['ece'];   // 0.25
```

Record a probability before the event resolves. Use integer 1 if it happened and 0 otherwise. Exclude unresolved events. Pass an array or generator of rows. The library makes one pass and keeps only bin totals.

- **Brier score** is the mean squared probability error.
- **Log loss** uses natural logarithms. An incorrect certainty gives positive infinity.
- **Expected calibration error** is the count-weighted mean absolute gap between predicted and observed frequencies across occupied bins. Compare runs using identical bin counts.

Lower scores are better. Inspect the count in each bin before interpreting small samples. The optional second argument defaults to 10 equal-width bins (1 to 10000 allowed). Bins start at zero. Each includes its lower boundary and the last includes 1. Empty bins are omitted. Each entry reports count, meanP and observed.

MIT License.
