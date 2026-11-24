<?php

namespace Oro\Bundle\ResourceLibraryBundle\Tests\Functional\Controller\Frontend;

use Oro\Bundle\RedirectBundle\Entity\Slug;
use Oro\Bundle\ResourceLibraryBundle\ContentVariantType\LiteratureApplicationNoteContentVariantType;
use Oro\Bundle\ResourceLibraryBundle\Tests\Functional\DataFixtures\LoadLiteratureApplicationNoteTestData;
use Oro\Bundle\TestFrameworkBundle\Test\WebTestCase;
use Oro\Bundle\WebCatalogBundle\Entity\ContentVariant;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class LiteratureApplicationNoteControllerTest extends WebTestCase
{
    protected function setUp(): void
    {
        $this->initClient();
        $this->loadFixtures([
            LoadLiteratureApplicationNoteTestData::class,
        ]);
    }

    public function testIndexActionReturnsSuccessfulResponse()
    {
        // The child nodes (literature_application_note_file_collection) share the route
        // oro_resource_library_literature_application_note_index, so findOneBy(routeName) is non-deterministic.
        /** @var ContentVariant|null $contentVariant */
        $contentVariant = static::getContainer()->get('doctrine')->getRepository(ContentVariant::class)->findOneBy([
            'type' => LiteratureApplicationNoteContentVariantType::TYPE,
        ]);
        self::assertNotNull($contentVariant);

        /** @var Slug|false $slug */
        $slug = $contentVariant->getSlugs()->first();
        self::assertInstanceOf(Slug::class, $slug);

        $this->client->request(Request::METHOD_GET, $slug->getUrl());
        $response = $this->client->getResponse();

        static::assertResponseStatusCodeEquals($response, Response::HTTP_OK);
    }
}
