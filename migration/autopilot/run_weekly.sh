#!/bin/bash
# Passage du lundi, partie site + concurrents (lecture seule). Usage : bash migration/autopilot/run_weekly.sh AAAA-MM-JJ LOGDIR
cd "$(dirname "$0")/../.."; D=$1; L=${2:-/tmp}; A=migration/autopilot
python3 $A/snapshot_competitors.py $D seo/competitors > $L/snap.log 2>&1 &
python3 migration/verify_launch.py --mode live --report seo/reports/verif-$D.md > $L/verif.log 2>&1
for i in 1 2 3; do
  python3 $A/extra_checks.py > $L/extra-$i.log 2>&1
  NODE_PATH=$(npm root -g) node $A/devis_etapes_check.js > $L/devis-$i.log 2>&1
  [ $i -lt 3 ] && sleep 60
done
python3 $A/fact_check.py > $L/facts.log 2>&1
wait; echo done
