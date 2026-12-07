<?php

namespace Janolaw\Janolawservice\Tests\Functional\Controller;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\Attributes\Test;
use Janolaw\Janolawservice\Controller\JanolawServiceController;
use Janolaw\Janolawservice\Domain\Repository\JanolawServiceRepository;
use Janolaw\Janolawservice\Utility\JanolawConfigurationUtility;
use TYPO3\CMS\Core\Cache\Frontend\FrontendInterface;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Http\Client\GuzzleClientFactory;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

class JanolawServiceControllerTest extends FunctionalTestCase
{
    private const LANG = 'gb';
    private const LEGAL_DETAILS = 'legaldetails';
    private const PDF = 'pdf_top';
    //test User-IDs and ShopIDs
    private const USERID_MULTILANGUAGE = 100282211;
    private const SHOPID_MULTILANGUAGE = 815904;

    protected array $testExtensionsToLoad = ['typo3conf/ext/janolawservice'];

    protected JanolawServiceController $janolawServiceController;

    /**
     * Sets up this test case.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $guzzleClient = new GuzzleClientFactory();
        $requestFactory = new RequestFactory($guzzleClient);
        $configUtil = new JanolawConfigurationUtility($requestFactory);
        $janolawSericeRepository = $this->getContainer()->get(JanolawServiceRepository::class);
        $persistenceManager = $this->getContainer()->get(PersistenceManager::class);

        $this->janolawServiceController = new JanolawServiceController(
            $this->createMock(FrontendInterface::class),
            $persistenceManager,
            $configUtil,
            $this->createMock(RequestFactory::class),
            $janolawSericeRepository,
            $this->createMock(ExtensionConfiguration::class),
        );
    }

    #[Test]
    public function getJanolawContentEmptyValuesTest()
    {
        $extConfig = new ExtensionConfiguration();
        $_extConfig = $extConfig->get(
            'janolawservice'
        );
        //we expect invalid for unset default values
        $result = $this->janolawServiceController->getJanolawContent(
            self::LEGAL_DETAILS,
            self::LANG,
            self::PDF,
            $_extConfig['user_id'],
            $_extConfig['shop_id']
        );

        self::assertEmpty($result);
    }
    #[Test]
    public function getJanolawContentMultilanguageTestFileSystem()
    {
        $result = $this->janolawServiceController->getJanolawContent(
            self::LEGAL_DETAILS,
            self::LANG,
            self::PDF,
            self::USERID_MULTILANGUAGE,
            self::SHOPID_MULTILANGUAGE
        );
        //check on Result
        self::assertNotNull($result);
        //check on PDF in FileSystem
        $path = Environment::getPublicPath() . '/typo3temp/janolaw/' . self::SHOPID_MULTILANGUAGE;
        self::directoryExists();
    }

    #[Test]
    public function getJanolawContentMultilanguageTestIfTablesExistsAndIsEmpty()
    {
        $result = $this->getAllRecords('tx_janolawservice_domain_model_janolawservice');
        self::assertNotNull($result);
        self::assertEmpty($result);
    }

    #[Test]
    public function importCSVinJanolawserviceDatabaseTable()
    {
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/janolawservice.csv');
        $result = $this->getAllRecords('tx_janolawservice_domain_model_janolawservice');
        self::assertNotEmpty($result);
        $result = $this->getAllRecords('tx_janolawservice_domain_model_janolawservice');
        $this->assertCSVDataSet(__DIR__ . '/../Fixtures/janolawservice.csv');
    }
    #[Test]
    public function getJanolawContentMultilanguageTestDatabase()
    {
        $content = $this->janolawServiceController->getJanolawContent(
            self::LEGAL_DETAILS,
            self::LANG,
            self::PDF,
            self::USERID_MULTILANGUAGE,
            self::SHOPID_MULTILANGUAGE
        );
        $result = $this->getAllRecords('tx_janolawservice_domain_model_janolawservice');
        self::assertNotEmpty($result);
        //check on Fallback in Database
        $this->getAllRecords('tx_janolawservice_domain_model_janolawservice');
        $this->assertCSVDataSet(__DIR__ . '/../Fixtures/janolawservice_withoutexternal.csv');
    }

    #[Test]
    public function storedContentIsUsedIfJanolawIsNotReachable()
    {
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/janolawservice.csv');

        $content = $this->createControllerWithoutConnection()->getJanolawContent(
            self::LEGAL_DETAILS,
            self::LANG,
            self::PDF,
            self::USERID_MULTILANGUAGE,
            self::SHOPID_MULTILANGUAGE
        );

        self::assertSame('external content', $content);
    }

    #[Test]
    public function connectionErrorIsNotHiddenWithoutStoredContent()
    {
        $this->expectException(ConnectException::class);

        $this->createControllerWithoutConnection()->getJanolawContent(
            self::LEGAL_DETAILS,
            self::LANG,
            self::PDF,
            self::USERID_MULTILANGUAGE,
            self::SHOPID_MULTILANGUAGE
        );
    }

    private function createControllerWithoutConnection(): JanolawServiceController
    {
        $configUtil = $this->createMock(JanolawConfigurationUtility::class);
        $configUtil->method('hasValidUserData')->willThrowException(
            new ConnectException('not reachable', new Request('GET', 'https://www.janolaw.de/'))
        );

        return new JanolawServiceController(
            $this->createMock(FrontendInterface::class),
            $this->getContainer()->get(PersistenceManager::class),
            $configUtil,
            $this->createMock(RequestFactory::class),
            $this->getContainer()->get(JanolawServiceRepository::class),
            $this->createMock(ExtensionConfiguration::class),
        );
    }
}
