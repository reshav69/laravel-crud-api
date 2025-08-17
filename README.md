basic crud api for products table(name,description,price) in laravel

used curl to test api:
```
curl -H "Content-Type: application/json;Accept: application/json" -X POST -d '{ "name":"ff","description":"uu", "price": 12}' http://127.0.0.1:8000/api/products | jq
curl -H "Content-Type: application/json;Accept: application/json" http://127.0.0.1:8000/api/products/1 | jq

curl -H "Content-Type: application/json;Accept: application/json" -X PUT -d '{ "name":"apple","description":"a round fruit", "price": 250}' http://127.0.0.1:8000/api/products/1 | jq
curl -H "Content-Type: application/json;Accept: application/json" -X DELETE http://127.0.0.1:8000/api/products/1 | jq
```
