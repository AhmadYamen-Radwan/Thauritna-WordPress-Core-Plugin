<?php

declare(strict_types = 1);

namespace Thauritna\Core\Core;

final class Plugin
{

    /** @var ServiceProviderInterface[] */
	public function __construct(private array $providers) {}

	/**
	 * Register WordPress hooks.
	 */
	public function registerHook(): void
	{
		add_action(
			'plugins_loaded',
			[$this, 'loadTextDomain']
		);

		foreach($this->providers as $provider){
		    $provider->register();
		}
	}

	/**
	 * Load plugin translations
	 */
	public function loadTextDomain(): void
	{
		load_plugin_textDomain(
			'thauritna-core',
			false,
			dirname(plugin_basename(THAURITNA_CORE_FILE)) . '/languages'
		);
	}

	/**
	 * Handle plugin activation
	 */
	public static function activate(): void
	{
		add_option(
			'thauritna_core_version',
			THAURITNA_CORE_VERSION
		);
	}
}
