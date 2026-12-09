.. _yaml-configuration:

==================
YAML configuration
==================

API resources can be configured in YAML files instead of PHP attributes. It is useful for classes you can not change,
e.g. models of other extensions, and for projects which keep configuration out of PHP classes.

API resources
=============

t3api reads all ``*.yaml`` and ``*.yml`` files from ``Configuration/T3api/Resources/`` of every loaded extension.
Top level key is the fully qualified class name, the options are the same as of the
:ref:`ApiResource attribute <getting-started_attributes-and-annotations>`:

.. code-block:: yaml
   :caption: EXT:my_ext/Configuration/T3api/Resources/Item.yaml

   Vendor\MyExt\Domain\Model\Item:
     collectionOperations:
       get:
         path: /items
         normalizationContext:
           groups: [api_item]
     itemOperations:
       get:
         path: /items/{id}
         normalizationContext:
           groups: [api_item]
     attributes:
       pagination_items_per_page: 20
     filters:
       - filterClass: SourceBroker\T3api\Filter\SearchFilter
         properties:
           title: partial
       - filterClass: SourceBroker\T3api\Filter\OrderFilter
         properties: [title, datetime]
     cascade:
       tags: [persist]

The same resource configured with attributes:

.. code-block:: php

   use SourceBroker\T3api\Attribute as T3api;
   use SourceBroker\T3api\Filter\OrderFilter;
   use SourceBroker\T3api\Filter\SearchFilter;

   #[T3api\ApiResource(
       collectionOperations: [
           'get' => [
               'path' => '/items',
               'normalizationContext' => ['groups' => ['api_item']],
           ],
       ],
       itemOperations: [
           'get' => [
               'path' => '/items/{id}',
               'normalizationContext' => ['groups' => ['api_item']],
           ],
       ],
       attributes: ['pagination_items_per_page' => 20],
   )]
   #[T3api\ApiFilter(SearchFilter::class, properties: ['title' => 'partial'])]
   #[T3api\ApiFilter(OrderFilter::class, properties: ['title', 'datetime'])]
   class Item extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
   {
       #[T3api\ORM\Cascade('persist')]
       protected ObjectStorage $tags;
   }

Options of a class:

- ``collectionOperations``, ``itemOperations``, ``attributes`` - see :ref:`operations`, :ref:`pagination`,
  :ref:`response-cache` and other chapters.
- ``filters`` - list of :ref:`filters <filtering>`, each with ``filterClass`` and optional ``strategy``,
  ``properties`` and ``arguments``, the same as arguments of ``ApiFilter`` attribute.
- ``cascade`` - :ref:`cascade persistence <handling_cascade_persistence>` by property name. It applies to properties
  declared in the configured class.

Rules:

- A class can be configured only once - in YAML or with ``ApiResource`` attribute or annotation. Both result in an
  exception. Filters and cascade from YAML are merged with attributes and annotations of the class.
- A class configured in two YAML files results in an exception.
- Unknown options result in an exception, to find typos early.
- Classes which do not exist or do not extend ``\TYPO3\CMS\Extbase\DomainObject\AbstractDomainObject`` are skipped,
  so an extension can configure models of an optional extension.

.. _yaml-configuration_serialization:

Serialization
=============

Serializer metadata is read from ``*.yaml`` and ``*.yml`` files in ``Configuration/T3api/Serialization/`` of every
loaded extension. The format is described in :ref:`serialization_yaml-metadata`:

.. code-block:: yaml
   :caption: EXT:my_ext/Configuration/T3api/Serialization/Item.yaml

   Vendor\MyExt\Domain\Model\Item:
     properties:
       title:
         groups: [api_item]
       tags:
         groups: [api_item]

.. note::

   Configuration is cached. After changing YAML files flush system caches ("Flush all caches" in backend).
