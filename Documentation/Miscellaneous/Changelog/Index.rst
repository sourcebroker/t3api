.. _changelog:

=====================================
Changelog
=====================================

6.0.0
=====
- [!!!] Remove support of Doctrine annotations. API resources, filters, cascade persistence and serializer metadata are configured only with PHP attributes of namespace ``SourceBroker\T3api\Attribute`` or in YAML, annotations (``@T3api\ApiResource``, ``@T3api\Serializer\Groups`` etc.) are not read anymore. Namespace ``SourceBroker\T3api\Annotation`` is removed. Migrate annotations to attributes with Rector, see :ref:`getting-started_migration-from-annotations`.
- [!!!] ``doctrine/annotations`` is no longer a dependency of t3api. Requirement of ``jms/serializer`` is raised to ``^3.30``.
- [!!!] Required values of serializer attributes are constructor arguments: ``Serializer\Groups``, ``Serializer\MaxDepth``, ``Serializer\SerializedName`` and ``Serializer\Type\RecordUri`` can not be created without them, ``Serializer\Type\CurrentFeUser`` takes the class name of the frontend user as string (e.g. ``#[CurrentFeUser(User::class)]``, array ``['value' => ...]`` is not supported). An attribute without required arguments (e.g. ``#[Groups]``) throws ``InvalidArgumentException`` with the class and property or method where it is used. See :ref:`getting-started_attributes`.
- [!!!] Own serializer types have to implement ``SourceBroker\T3api\Attribute\Serializer\Type\TypeInterface`` and be PHP attributes. See :ref:`getting-started_migration-from-annotations`.
- [!!!] ``ApiFilter::createFromAnnotations()`` is renamed to ``ApiFilter::createFromAttribute()``, protected ``ApiResourceFactory::getApiResourceAnnotation()`` to ``getApiResourceAttribute()`` and protected ``SerializerMetadataService::getPropertyMetadataFromAnnotations()`` to ``getPropertyMetadataFromConfigurations()``. Constructor of ``SourceBroker\T3api\Domain\Model\ApiResource`` takes ``SourceBroker\T3api\Attribute\ApiResource``. ``SerializerService::getAnnotationsCacheDirectory()`` and protected ``SerializerService::getAnnotationReader()`` are removed.
- Configure ``ApiResource``, ``ApiFilter``, ``ORM\Cascade`` and serializer metadata (``Groups``, ``MaxDepth``, ``SerializedName``, ``VirtualProperty``, ``Exclude``, ``ReadOnlyProperty``, ``Type\*``) with PHP attributes of namespace ``SourceBroker\T3api\Attribute``. See :ref:`getting-started_attributes`.
- Configure API resources (operations, attributes, filters and cascade persistence) in YAML files in ``Configuration/T3api/Resources/`` of loaded extensions, e.g. for models of other extensions. See :ref:`yaml-configuration`.
- Read serializer YAML metadata from ``Configuration/T3api/Serialization/`` of loaded extensions without registration in ``serializerMetadataDirs``. See :ref:`yaml-configuration_serialization`.
- Documentation: migration from annotations to attributes with Rector. See :ref:`getting-started_migration-from-annotations`.

5.0.0
=====
- Read ``TYPO3_*`` attributes of the serialization context from ``NormalizedParams`` of the current request instead of ``GeneralUtility::getIndpEnv()`` (deprecated since TYPO3 14.3). ``TYPO3_PROXY`` contains whether the request comes through a configured reverse proxy (before it was always empty). See :ref:`serialization_expression-language`.
- [!!!] Apply ``allowedFileExtensions`` of the resource ``upload`` settings to its operations. Before, an operation without its own ``allowedFileExtensions`` used ``$GLOBALS['TYPO3_CONF_VARS']['GFX']['imagefile_ext']``. Review the list when you rely on the previous behaviour. Configured extensions are compared case-insensitively.
- OpenAPI specification documents ``403 Forbidden`` (instead of ``404 Not Found``) for operations with ``security`` or ``security_post_denormalize``, the same status as returned by the API.
- [!!!] A new file reference created by ``uidLocal`` requires ``fileToken`` returned for the file by the API, otherwise ``400 Bad Request`` is returned. The same applies to a new file of a property of type ``File`` or a class extending it (``{"uid": 101, "fileToken": "..."}``). The token is returned in the response of upload endpoints and of operations with ``"fileTokens"=true`` in ``normalizationContext`` (files offered for selection, ``file.fileToken`` for file references). Pass ``fileToken`` when saving a reference. Custom upload code has to grant tokens with ``FileTokenService::grant()``. See :ref:`handling_file_upload_file_token`.
- Invalid values of file and file reference properties (e.g. a text or a boolean instead of an identifier or an object) return ``400 Bad Request`` instead of HTTP 500 or clearing the property.
- Files (classes extending Extbase's ``File``) nested in a response (e.g. members of a collection) are serialized like other objects, the same as in an item response, instead of the file reference output.
- [!!!] Existing records of relations stored in the related table (TCA ``inline`` with ``foreign_field``, TCA ``file``) can be assigned or updated by ``uid`` only when they already belong to the same property of the same record, otherwise ``400 Bad Request`` is returned. New records are passed without ``uid``. Fixes cascade update in ``PUT`` requests (all relation types). A not existing record passed by ``uid`` returns ``400 Bad Request`` instead of HTTP 500. See :ref:`handling_cascade_persistence_inline_relations`.
- Keep properties missing in the request body when an existing record is updated (``PATCH``, cascade update of a related record). Newer versions of JMS serializer set the declared default value of such properties (e.g. ``protected string $title = ''``), so all properties which were not sent were reset.
- Fix response cache identifier for ``identifierExpressions`` returning an array (e.g. ``frontend.user.userGroupIds``) - array items are part of the identifier now. Tag expressions returning an array add a tag per item. See :ref:`response-cache`.
- [!!!] Validate origin and content type of requests changing data: requests from another origin not allowed by CORS ``allowOrigin`` return ``403 Forbidden``, JSON body without JSON ``Content-Type`` returns ``415 Unsupported Media Type``. Add origins of frontend applications to ``allowOrigin`` and send ``Content-Type: application/json``. See :ref:`cors_write_requests`.
- Fix response cache invalidation when the page cache is cleared from the backend (cache tags passed as a list were ignored, numeric tags caused errors).
- Log unexpected exceptions with an event ID. Outside of ``Development`` context HTTP 500 response contains a generic message with this event ID instead of the exception message. See :ref:`ThrowableSubscriber <serialization_subscribers_throwable_subscriber>`.
- Return HTTP 500 for PHP errors (e.g. ``TypeError``) as API response with CORS headers instead of rethrowing them to TYPO3. [`issue <https://github.com/sourcebroker/t3api/issues/38>`__]
- [!!!] Return ``400 Bad Request`` (``SourceBroker\T3api\Exception\BadRequestException``) instead of HTTP 500 for invalid client input: malformed JSON or non-object request body, invalid value of a relation, unknown order direction, missing coordinates of distance filter.
- [!!!] Validate language header (``X-Locale``): unknown language identifier returns ``400 Bad Request`` instead of HTTP 500, non-numeric value returns ``400 Bad Request`` instead of default language. Disabled language is available only for backend users with access to it. See :ref:`multilanguage`.
- Refactor ``CurrentFeUser`` handling. See :ref:`current user assignment <use-cases_current-user-assignment>`.
- [!!!] CORS refactor: unify response handling, normalize configuration lists and improve preflight and cache behavior. Origin patterns now match complete origins. Review ``allowOrigin`` configuration and custom ``OPTIONS`` response handling when upgrading. See :ref:`cors`.
- [!!!] Embed ``goldspecdigital/oooas`` library (PHP 8.5 compatibility). The package is no longer a dependency, namespace ``GoldSpecDigital\ObjectOrientedOAS`` is renamed to ``SourceBroker\T3api\OpenApi``. Update imports in custom filters implementing ``OpenApiSupportingFilterInterface`` and custom :ref:`collection response classes <customization_collection-response-schema>`. [`commit <https://github.com/sourcebroker/t3api/commit/9d63ab0>`__]
- [!!!] ``@T3api\Serializer\Type\PasswordHash`` returns ``null`` on serialization instead of the stored password hash. Use ``@T3api\Serializer\Type\PasswordHash(serialize=true)`` to return the hash as before, see :ref:`serialization_handlers_password-hash`. [`commit <https://github.com/sourcebroker/t3api/commit/b08a512>`__]
- [!!!] Refactor expression evaluation in access checkers. Protected method ``AbstractAccessChecker::getExpressionLanguageResolver()`` is removed, use ``evaluateExpression()`` instead. [`commit <https://github.com/sourcebroker/t3api/commit/77e4c0e>`__]
- [!!!] Generate and validate :ref:`slug fields <operations_slugs>` according to TCA configuration on POST, PUT and PATCH operations. Slug values sent by the client are sanitized and made unique.
- Skip cHash validation for API query arguments (filters, pagination, ordering) when ``cacheHash.enforceValidation`` is enabled. [`commit <https://github.com/sourcebroker/t3api/commit/6ad426e>`__]
- Validate pagination parameters like API Platform: invalid ``page`` / ``itemsPerPage`` returns ``400 Bad Request``, ``itemsPerPage=0`` returns only ``hydra:totalItems``, empty collection has one page in ``hydra:view``. See :ref:`pagination`. [`commit <https://github.com/sourcebroker/t3api/commit/50d1b28>`__]
- Add ``@id`` to related objects when their API resource class is set as ``type`` in YAML metadata. See :ref:`integration`. [`commit <https://github.com/sourcebroker/t3api/commit/fbd795a>`__]
- Add ``version`` and ``providesPackages`` to ``composer.json`` (TYPO3 14.3 classic mode metadata).
- Return creation and modification date (TCA ``ctrl.crdate`` and ``ctrl.tstamp``) stored by TYPO3 in response of POST, PUT and PATCH operations. Fixes HTTP 500 after creating record without creation date when getter does not allow ``null``.
- Rewrite generated serializer metadata only when it changes. Fixes random HTTP 500 (``include(...cache.php): Failed to open stream``) on parallel requests in Development context.
- Add TYPO3 14 support. [`commit <https://github.com/sourcebroker/t3api/commit/5de5826>`__]
- Add PHP 8.5 support. [`commit <https://github.com/sourcebroker/t3api/commit/81878f4>`__]
- Add tag-based :ref:`response cache <response-cache>` for GET endpoints. [`commit <https://github.com/sourcebroker/t3api/commit/c35a0ab>`__]
- Clear API response cache when the frontend cache is flushed. [`commit <https://github.com/sourcebroker/t3api/commit/11e37c8>`__]
- Add :ref:`query modifiers <filtering_custom-filters_query-modifiers>` and :ref:`ordered UIDs filter <filtering_ordered-uids-filter>` - return collections in externally resolved order. [`commit <https://github.com/sourcebroker/t3api/commit/ebb9d75>`__]
- Allow API sites in backend Content Security Policy (OpenAPI view in backend module for multiple sites). [`commit <https://github.com/sourcebroker/t3api/commit/9d63ab0>`__]
- Add TYPO3 v14 module icon, clean up backend module. [`commit <https://github.com/sourcebroker/t3api/commit/add7aa5>`__]
- Swagger UI in the backend module does not use the online validator of swagger.io.
- Refactor language support for TYPO3 12/13/14. [`commit <https://github.com/sourcebroker/t3api/commit/f8715d5>`__]
- Handle upload ``conflictMode`` across TYPO3 versions. [`commit <https://github.com/sourcebroker/t3api/commit/22c680e>`__]
- Resolve current frontend user from Context instead of TSFE. [`commit <https://github.com/sourcebroker/t3api/commit/ddaefd0>`__]
- Return empty string for empty or unresolvable typolinks. [`commit <https://github.com/sourcebroker/t3api/commit/7bd1b14>`__]
- Resolve current site from ``TYPO3_REQUEST``, do not throw on CLI. [`commit <https://github.com/sourcebroker/t3api/commit/be24f1b>`__]
- Skip t3api route enhancer when current site cannot be resolved. [`commit <https://github.com/sourcebroker/t3api/commit/0bb0ce6>`__]
- Use event request when enriching page cache identifier. [`commit <https://github.com/sourcebroker/t3api/commit/46ab141>`__]
- Delegate to ``Typo3ConditionFunctionsProvider`` instead of extending it. [`commit <https://github.com/sourcebroker/t3api/commit/4442dce>`__]
- Add PHPStan 2 compatibility, rector, PHPUnit attributes. [`commit <https://github.com/sourcebroker/t3api/commit/80ce99b>`__]
- Documentation: ``storagePid`` limits only collection operations, item operations need ``security``. See :ref:`storage pages <security_storage-pid>`.
- Documentation: real examples for TYPO3 14 testing instance, new pages for pagination, security, serialization, integration and file upload.

4.1.3
=====
- Remove (for now) the new feature ``withBooleanQuery``. [`commit <https://github.com/sourcebroker/t3api/commit/a89988f>`__]
- Trim colon from binds to prevent ``Named parameter "text_ma_xxx" does not have a bound value`` error on ``matchAgainst`` search. [`commit <https://github.com/sourcebroker/t3api/commit/5add3ae>`__]
- Refine file reference handling for POST requests. [`commit <https://github.com/sourcebroker/t3api/commit/1051181>`__]

4.1.2
=====
- Bring back support for random hash base in TYPO3 v12. [`commit <https://github.com/sourcebroker/t3api/commit/92359ba>`__]

4.1.1
=====
- Resolve caching issues on TYPO3 v13. [`commit <https://github.com/sourcebroker/t3api/commit/c961fea>`__]

4.1.0
=====
- PHP 8.4 compatibility. [`commit <https://github.com/sourcebroker/t3api/commit/fdf013c>`__]
- Mark nullable parameters explicit. [`commit <https://github.com/sourcebroker/t3api/commit/78f2aaa>`__]

4.0.3
=====
- Fix m:n relations filter. [`commit <https://github.com/sourcebroker/t3api/commit/2992943>`__]
- Fix support for processors. [`commit <https://github.com/sourcebroker/t3api/commit/392b90c>`__]

4.0.0
=====
- Add TYPO3 13 support. [`commit <https://github.com/sourcebroker/t3api/commit/f7343f4>`__]

3.0.5
=====
- Fix "array offset on null". [`commit <https://github.com/sourcebroker/t3api/commit/c489e84>`__]

3.0.4
=====
- Harden against undefined array key. [`commit <https://github.com/sourcebroker/t3api/commit/3d364e4>`__]

3.0.3
=====
- Allow edge cases when ``TYPO3_REQUEST`` may be null in ``EnrichHashBase`` hook. [`commit <https://github.com/sourcebroker/t3api/commit/a2867c0>`__]
- Fix concurrent API calls in development mode (serializer metadata writing/loading was not thread safe). [`commit <https://github.com/sourcebroker/t3api/commit/a537c1a>`__]

3.0.1
=====
- Fix wrong usage of repository variable. [`commit <https://github.com/sourcebroker/t3api/commit/5260119>`__]

3.0.0
=====
- [!!!] Changes signal slots into PSR-14 events [`issue <https://github.com/sourcebroker/t3api/issues/67>`__]
- Protect against "&cHash empty" error when ``cacheHash.enforceValidation`` is set to ``true`` [`issue <https://github.com/sourcebroker/t3api/issues/81>`__]
- Add testing instance for TYPO3 12, remove testing instance for TYPO3 10. Change PHP to 8.1 for testing instances.
- [!!!] Drop TYPO3 10, TYPO3 11 on dependencies. Update dependencies to TYPO3 12.
- Move changing language request set in header X-Locale to earlier stage, before "typo3/cms-frontend/tsfe". Add support for setting language of api request by standard language prefix instead of header X-Locale. [`commit <https://github.com/sourcebroker/t3api/commit/c36be252>`__]
- Prevent FileReferenceHandler and ImageHandler from throwing error on problems with processing, missing file etc. [`commit <https://github.com/sourcebroker/t3api/commit/b2f4c63a>`__]
- Add crop support for ImageHandler [`commit <https://github.com/sourcebroker/t3api/commit/a7481f41>`__]
- Add essential meta information to the OpenAPI spec [`commit <https://github.com/sourcebroker/t3api/commit/f7b3c1ef>`__]
- Do not convert empty string to absolute url [`commit <https://github.com/sourcebroker/t3api/commit/0518d3d4>`__]
- Refactor link generation. Replace getTypoLink_URL with linkFactory. [`commit <https://github.com/sourcebroker/t3api/commit/47f9bbfa>`__]
- Add support for graceful exception handling for serialization process in TYPO3 [`commit <https://github.com/sourcebroker/t3api/commit/ea6bae2c>`__]
- Add optional @type attribute for resource. As this is rarely used, and can influence size of response, it must be activated by adding a subscriber to serializerSubscribers array. [`commit <https://github.com/sourcebroker/t3api/commit/32b73726>`__]

2.0.3
=====
- Extend dependency for symfony/cache to prevent t3api from downgrading symfony/cache in TYPO3 11 environments [`commit <https://github.com/sourcebroker/t3api/commit/b053679>`__]

2.0.2
=====
- PHP 8.1 fix warning about undefined array key "cacheCmd" [`commit <https://github.com/sourcebroker/t3api/commit/1eaf111>`__]
- Add PHP 8.1 to CI matrix. [`commit <https://github.com/sourcebroker/t3api/commit/e8306d21>`__]
- Update local installer [`commit <https://github.com/sourcebroker/t3api/commit/5fa2ba12>`__]

2.0.1
=====
- Changes signal slot parameters structure to indexed array instead of associative for slots afterProcessOperation and afterDeserializeOperation [`commit <https://github.com/sourcebroker/t3api/commit/1104c97>`__]
- Excludes property from serialization to avoid an error on serialize process [`commit <https://github.com/sourcebroker/t3api/commit/1ec116c>`__]

2.0.0
=====
- Move from travis to github actions [`commit <https://github.com/sourcebroker/t3api/commit/1e10ad6b>`__]
- Make php-cs-fixer config form TYPO3/coding-standards. Update .editorconfig from TYPO3/coding-standards [`commit <https://github.com/sourcebroker/t3api/commit/6a36dd3d>`__]
- Refactor ddev for test instances. [`commit <https://github.com/sourcebroker/t3api/commit/96e2903f>`__]
- Adds support for TYPO3 v11 [`issue <https://github.com/sourcebroker/t3api/issues/48>`__]
- Makes it possible to include custom paths as API resources [`issue <https://github.com/sourcebroker/t3api/issues/22>`__]
- Adds support for API resources inside subdirectories of ``Classes/Domain/Model/`` [`issue <https://github.com/sourcebroker/t3api/issues/22>`__]
- [!!!] Drops support for TYPO3 < 10.4
- [!!!] Changes annotation ``ReadOnly`` to ``ReadOnlyProperty`` [`commit 1 <https://github.com/sourcebroker/t3api/commit/dc51a69c2b09edfb429a31e687b94cbcd267c8ff>`__; `commit 2 <https://github.com/sourcebroker/t3api/commit/1c1bbc99121ddf8d4f6bbb8da2ff18dd461227f0>`__]
- [!!!] Changes signal slot ``\SourceBroker\T3api\Serializer\ContextBuilder\ContextBuilderInterface::SIGNAL_CUSTOMIZE_SERIALIZER_CONTEXT_ATTRIBUTES`` parameters structure to indexed array instead of associative [`commit <https://github.com/sourcebroker/t3api/commit/6eb56b9161956150c654be1421ca05dbc17ec3b0>`__]

1.2.3
=====
- Handle edge cases for forcing absolute url. [`issue <https://github.com/sourcebroker/t3api/issues/17>`__; `aeb7081 <https://github.com/sourcebroker/t3api/commit/aeb708154cd957fc79d576a88b11faaeaca40ade>`__]
- Handle case when file is not available on system file. [`issue <https://github.com/sourcebroker/t3api/issues/33>`__; `2765ccf <https://github.com/sourcebroker/t3api/commit/2765ccf5105ca47c6c005292aa15c29ef17ca200>`__; `11be8dd <https://github.com/sourcebroker/t3api/commit/11be8ddd53018fc85d4f7cdeaec6688207607ec2>`__; `53af4ab <https://github.com/sourcebroker/t3api/commit/53af4ab669afac0d9103eef56dafd38a0b866d80>`__]
- Handle edge cases for combining url and host in UrlService::forceAbsoluteUrl [`099df00 <https://github.com/sourcebroker/t3api/commit/099df001009c1b111b01031be04202df8f4ba8f9>`__]

1.2.2
=====
- Fixes composer dependencies conflict regarding doctrine/cache [`pull request <https://github.com/sourcebroker/t3api/pull/43>`__; `discussion <https://github.com/sourcebroker/t3api/discussions/37>`__]
- Unifies expression language context for all usages [`84cb085 <https://github.com/sourcebroker/t3api/commit/84cb085a3de05040682aae9b5ed7c916a06ac21c>`__; `85c2455 <https://github.com/sourcebroker/t3api/commit/85c2455baa93a2f6e37f015444ab49a7d3bee629>`__]
- Differentiates cache for API resource according to site's and API base path [`f54843c <https://github.com/sourcebroker/t3api/commit/f54843cac428d529b9dbfdf35e7cf84f0520c5f2>`__]
- Adds possibility to set different serializer context attributes for serialization and deserialization [`bbf104d <https://github.com/sourcebroker/t3api/commit/bbf104d99be8a645bda122ff90d702136e4c4a38>`__]

1.2.0
=====

- Implements support for CORS configuration [`pull request <https://github.com/sourcebroker/t3api/pull/28>`__] [:ref:`doc <cors>`]
- Implements request processors and moves language handling into processor [`2f9a75e <https://github.com/sourcebroker/t3api/commit/2f9a75e1683c857b2326ced041e84870bcc170f9>`__]
- Base development version on DDEV
- Implements easy and safe way to assign current frontend user to records [`56a38d7 <https://github.com/sourcebroker/t3api/commit/56a38d7179d30a4f5937f837f776b5dfb72bd2d1>`__] [:ref:`doc <use-cases_current-user-assignment>`]
- Adds support for RTE on serialization [`3c09f5 <https://github.com/sourcebroker/t3api/commit/3c09f5b3abe39112cb4d36a69d6cd1e559551fd7>`__]
- Adds support for password hashing on serialization [`78dcbef <https://github.com/sourcebroker/t3api/commit/78dcbef6ebb3e573292bfd122ee6b3f4bcdd80c9>`__]
- Fixes current site resolver
- Extends backend module by site selector [`3389936 <https://github.com/sourcebroker/t3api/commit/33899360d2f20950072e5a0d02169435faed7ddc>`__]
