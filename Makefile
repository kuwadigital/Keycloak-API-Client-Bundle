# Makefile for "demo" project
SHELL=/bin/bash

OS=$(shell uname)

PROJECT_SRC= $(PWD)
PROJECT_INFRASTRUCTURE= $(PWD)/docker

include $(shell find ${PROJECT_INFRASTRUCTURE} -maxdepth 1 -name '.env*' ! -name '*.dist' | sort -n )

USER_UID=$(shell id -u)
USER_GID=$(shell id -g)


# set docker build environment based on env variable DOCKER_BUILD_ENVIRONMENT
DOCKER_COMPOSE_FILES=-f ${PROJECT_INFRASTRUCTURE}/docker-compose.yml

# set debug output option
ifeq (${MAKE_DEBUG_OUTPUT}, 0)
	DEBUG_OUTPUT_OPTION=2>&1> /dev/null
else
	DEBUG_OUTPUT_OPTION=
endif


help:
	@tabs 4
	@echo ""
	@echo ""
	@echo "usage: make COMMAND"
	@echo ""
	@echo "Application commands:"
	@echo "====================="
	@echo "  app-upload-package-dev-nexus		Create composer package with given version number and upload into nexus composer dev repo: make app-upload-package-dev-nexus version=\"1.1.0\". Notice: uploaded version is <GIVEN-VERSION-NUMBER>-dev"
	@echo "  app-upload-package-prod-nexus		Create composer package with given version number and upload into nexus composer prod repo: make app-upload-package-prod-nexus version=\"1.1.0\". Notice: uploaded version is <GIVEN-VERSION-NUMBER>"
	@echo "  app-codestyle						Run code style check"
	@echo "  app-codestyle-fix					Run code style check and fix the problem automatically"
	@echo "  app-staticcodeanalyse				Run static code analyse by using phpstan"
	@echo "  app-unittest						Run app unit tests"
	@echo "  app-functionaltest					Run app funcational tests"
	@echo "  app-acceptancetest					Run app acceptance tests"
	@echo "  app-execute-tests					Run all tests (codestyle, staticcodeanalyse, unittest, functionaltest, acceptancetest)"
	@echo ""
	@echo ""
	@echo "Docker commands:"
	@echo "====================="
	@echo "  docker-destroy				Destroy the docker containers."
	@echo "  docker-cli					Execute a bash command on the given docker-compose service: make docker-cli command=\"ls -la\""
	@echo "  docker-shell				Start a bash shell in container"
	@echo ""
	@echo ""

#####################
#### HELPER FUNCTION
#####################
create-init-folder:
	@if [ ! -d  "$(HOME)/.composer" ]; then mkdir $(HOME)/.composer ${DEBUG_OUTPUT_OPTION}; fi


#####################
### APPLICATION
#####################
app-upload-package-dev-nexus:
	@if [ -z "${pre-execution}" ] || [ ${pre-execution} -eq 1 ]; then \
		$(MAKE) create-init-folder; \
	fi
	$(MAKE) docker-cli command="composer push --repository=dev $(version)-dev"
	@echo
	@echo


app-upload-package-prod-nexus:
	@if [ -z "${pre-execution}" ] || [ ${pre-execution} -eq 1 ]; then \
		$(MAKE) create-init-folder; \
	fi
	$(MAKE) docker-cli command="composer push --repository=prod $(version)"
	@echo
	@echo


app-codestyle:
	@if [ -z "${pre-execution}" ] || [ ${pre-execution} -eq 1 ]; then \
		$(MAKE) create-init-folder; \
		$(MAKE) docker-cli command="composer install"; \
	fi
	$(MAKE) docker-cli command="vendor/bin/ecs --ansi"
	@if [ -z "${post-execution}" ] || [ ${post-execution} -eq 1 ]; then \
		$(MAKE) docker-destroy; \
	fi
	@echo
	@echo


app-codestyle-fix:
	@if [ -z "${pre-execution}" ] || [ ${pre-execution} -eq 1 ]; then \
		$(MAKE) create-init-folder; \
		$(MAKE) docker-cli command="composer install"; \
	fi
	$(MAKE) docker-cli command="vendor/bin/ecs --ansi --fix"
	@if [ -z "${post-execution}" ] || [ ${post-execution} -eq 1 ]; then \
		$(MAKE) docker-destroy; \
	fi
	@echo
	@echo


app-staticcodeanalyse:
	@if [ -z "${pre-execution}" ] || [ ${pre-execution} -eq 1 ]; then \
		$(MAKE) create-init-folder; \
		$(MAKE) docker-cli command="composer install"; \
		$(MAKE) docker-cli command="vendor/bin/codecept build"; \
	fi
	$(MAKE) docker-cli command="vendor/bin/phpstan analyse --ansi"
	@if [ -z "${post-execution}" ] || [ ${post-execution} -eq 1 ]; then \
		$(MAKE) docker-destroy; \
	fi
	@echo
	@echo


app-unittest:
	@if [ -z "${pre-execution}" ] || [ ${pre-execution} -eq 1 ]; then \
		$(MAKE) create-init-folder; \
		$(MAKE) docker-cli command="composer install"; \
	fi
	$(MAKE) docker-cli command="vendor/bin/codecept run Unit"
	@if [ -z "${post-execution}" ] || [ ${post-execution} -eq 1 ]; then \
		$(MAKE) docker-destroy; \
	fi
	@echo
	@echo


app-functionaltest:
	@if [ -z "${pre-execution}" ] || [ ${pre-execution} -eq 1 ]; then \
		$(MAKE) create-init-folder; \
		$(MAKE) docker-cli command="composer install"; \
	fi
	$(MAKE) docker-cli command="vendor/bin/codecept run Functional"
	@if [ -z "${post-execution}" ] || [ ${post-execution} -eq 1 ]; then \
		$(MAKE) docker-destroy; \
	fi
	@echo
	@echo


app-acceptancetest:
	@if [ -z "${pre-execution}" ] || [ ${pre-execution} -eq 1 ]; then \
		$(MAKE) create-init-folder; \
		$(MAKE) docker-cli command="composer install"; \
	fi
	$(MAKE) docker-cli command="vendor/bin/codecept run Acceptance"
	@if [ -z "${post-execution}" ] || [ ${post-execution} -eq 1 ]; then \
		$(MAKE) docker-destroy; \
	fi
	@echo
	@echo


app-execute-tests:
	$(MAKE) create-init-folder
	$(MAKE) docker-cli command="composer install"
	$(MAKE) docker-cli command="vendor/bin/codecept build"
	$(MAKE) app-codestyle pre-execution=0 post-execution=0
	$(MAKE) app-staticcodeanalyse pre-execution=0 post-execution=0
	$(MAKE) app-unittest pre-execution=0 post-execution=0
	$(MAKE) app-functionaltest pre-execution=0 post-execution=0
	$(MAKE) app-acceptancetest pre-execution=0 post-execution=0
	$(MAKE) docker-destroy
	@echo
	@echo



#####################
### PHPCLI SERVICE
#####################
phpcli-composer-repo-login: create-init-folder
	@echo "Enter your ldap credential or your credential of the nexus private composer repo!"
	@read -p "Enter ldap username: " ldapUsername; \
		read -s -p "Enter ldap password: " ldapPassword; \
		docker run -e USER_UID=${USER_UID} -e USER_GID=${USER_GID} -e COMPOSER_HOME=${PHPCLI_COMPOSER_HOME_FOLDER} --mount type=bind,source=${HOME}/.composer,target=${PHPCLI_COMPOSER_HOME_FOLDER} \
			-it ${PRIVATE_DOCKER_REPO_URL}/${PHPCLI_DOCKERIMAGE} sh -c "composer config --global http-basic.${PRIVATE_COMPOSER_HOSTNAME} $$ldapUsername $$ldapPassword && chown ${USER_UID}:${USER_GID} ${PHPCLI_COMPOSER_HOME_FOLDER}/ -R"



#####################
### DOCKER
#####################
docker-destroy:
	@docker-compose ${DOCKER_COMPOSE_FILES} down --remove-orphans -v


docker-images-destroy:
	@docker-compose ${DOCKER_COMPOSE_FILES} down --rmi all


docker-cli:
	@docker-compose ${DOCKER_COMPOSE_FILES} run --rm --remove-orphans -T ${PHPCLI_SERVICE} ${command} || ($(MAKE) docker-destroy && exit 1)


docker-shell:
	@docker-compose ${DOCKER_COMPOSE_FILES} run --rm --remove-orphans -it -p "18080:18080" ${PHPCLI_SERVICE} bash


docker-repo-login:
	docker login ${PRIVATE_DOCKER_REPO_URL}


.PHONY: help

.EXPORT_ALL_VARIABLES:
