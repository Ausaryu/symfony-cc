.PHONY: phpcsfixer phpstan lint

phpcsfixer:
	vendor/bin/php-cs-fixer	fix

phpstan:
	vendor/bin/phpstan analyse

lint: phpcsfixer phpstan
