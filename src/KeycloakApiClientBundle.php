<?php

declare(strict_types=1);

namespace YourVendor\KeycloakApiClient;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use YourVendor\KeycloakApiClient\Serializer\AttributeNormalizer;
use YourVendor\KeycloakApiClient\Serializer\CollectionDenormalizer;
use YourVendor\KeycloakApiClient\Service\KeycloakApiService;

class KeycloakApiClientBundle extends AbstractBundle
{
    public function configure(DefinitionConfigurator $definition): void
    {
        // The root key of your bundle configuration is automatically determined from your bundle name
        // it's the snake case of the bundle name without the Bundle suffix) in this case enqueue_extended
        $definition->rootNode()
            ->children()
                ->scalarNode('oauth2_http_client')->isRequired()->end()
                ->scalarNode('base_uri')->defaultNull()->end() // if not set, will use the base_uri from the oauth2 client config
                ->scalarNode('realm')->isRequired()->end()
            ->end()
        ;
    }


    public function prependExtension(ContainerConfigurator $containerConfigurator, ContainerBuilder $containerBuilder): void
    {
        // This runs before loadExtension and can access other bundle configs
        $configs = $containerBuilder->getExtensionConfig('oauth2_http_client');

        // Store for later use
        $containerBuilder->setParameter('oauth2_http_client_configs', $configs);
    }


    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        // load service YAML file
        $container->import('../config/services.yaml');

        // get all configs set for the oauth2_http_client bundle
        $oauth2HttpClientConfigs = $builder->getParameter('oauth2_http_client_configs');

        // Get the service name from config
        $clientServiceName = $config['oauth2_http_client']; // e.g., 'keycloakAdminRestApi'


        // Get the base URL from the extension config or if null from  the oauth2 client bundle config
        $baseUrl = $config['base_uri'] ?? $oauth2HttpClientConfigs[0]['http_services'][$clientServiceName]['base_uri'];

        // $builder->registerAliasForArgument($clientServiceName, OAuth2HttpClientInterface::class, 'keycloakClient');

        // Register the abstract Resource class with proper service reference and string binding
        $builder
            ->register(KeycloakApiService::class)
            ->setAutowired(true)
            ->setAutoconfigured(true)
            ->setArguments([
                new Reference($clientServiceName),
                $baseUrl,
                $config['realm']
            ])
        ;

        // to prevent circular reference issues disable autowiring for the normalizer
        $builder
            ->register(AttributeNormalizer::class)
            ->setAutowired(false)  // Disable autowiring
            ->setAutoconfigured(true)  // Keep autoconfigure for normalizer tags
        ;

        // to prevent circular reference issues disable autowiring for the normalizer
        $builder
            ->register(CollectionDenormalizer::class)
            ->setAutowired(false)  // Disable autowiring
            ->setAutoconfigured(true)  // Keep autoconfigure for normalizer tags
        ;
    }
}
