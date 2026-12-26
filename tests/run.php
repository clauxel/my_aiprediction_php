<?php
use AiPrediction\ForecastScore\Score;
require $argv[1] ?? __DIR__.'/../src/Score.php';
$n = 0;
function check(bool $ok): void {
    global $n;
    if (!$ok) throw new Exception("Failure at $n");
    ++$n;
}
function row($p, $y) { return ['p'=>$p, 'outcome'=>$y]; }
$r = Score::evaluate([row(.75,1), row(.25,0)],2);
check($r['brier'] === .0625);
check($r['ece'] === .25);
check(abs($r['logLoss'] + log(.75)) < 1e-14);
check($r['count'] === 2);
check(Score::evaluate([row(1,0)])['logLoss'] === INF);
check(Score::evaluate([row(0,1)])['logLoss'] === INF);
check(Score::evaluate([row(0,0),row(1,1)])['logLoss'] == 0);
check(Score::evaluate([row(.5,0),row(.5,1)])['ece'] == 0);
check(array_keys(Score::evaluate([row(0,0),row(.5,1),row(1,1)])['bins']) === [0,5,9]);
function rows() { yield row(.25,0); yield row(.75,1); }
check(Score::evaluate(rows(),2) === $r);
foreach ([[],[null],[[]],[row(NAN,1)],[row(INF,1)],[row(-1,0)],[row(2,1)],[row('.1',0)],[row(.5,true)]] as $bad) {
    try { Score::evaluate($bad); check(false); } catch (InvalidArgumentException $e) { check(true); }
}
foreach ([0,10001] as $bins) {
    try { Score::evaluate([row(1,1)],$bins); check(false); } catch (InvalidArgumentException $e) { check(true); }
}
for ($i=0; $i<=100; $i++) {
    $p=$i/100;
    $x=Score::evaluate([row($p,0),row(1-$p,1)],1);
    check(abs($x['brier']-$p*$p)<1e-14);
    check($x['ece']<1e-14);
}
echo "$n checks passed\n";
