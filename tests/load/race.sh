#!/usr/bin/env bash
# 100 concurrent buyers, 10 items: on a fresh database expect 10 x 201 and 90 x 409.
seq 100 | xargs -P100 -I{} curl -s -o /dev/null -w "%{http_code}\n" \
  -X POST http://localhost:8000/api/products/1/reserve \
  -H 'Content-Type: application/json' -H 'Accept: application/json' \
  -d '{"user_id":{}}' | sort | uniq -c
