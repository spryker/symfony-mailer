<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SymfonyMailer\Business;

use Codeception\Test\Unit;
use Spryker\Zed\Locale\LocaleDependencyProvider;
use Spryker\Zed\SymfonyMailer\Business\SymfonyMailerBusinessFactory;
use SprykerTest\Zed\SymfonyMailer\SymfonyMailerBusinessTester;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SymfonyMailer
 * @group Business
 * @group SymfonyMailerRendererTranslatorTest
 * Add your own group annotations below this line
 */
class SymfonyMailerRendererTranslatorTest extends Unit
{
    /**
     * @uses \Spryker\Zed\Twig\Communication\Plugin\Application\TwigApplicationPlugin::SERVICE_TWIG
     */
    protected const string SERVICE_TWIG = 'twig';

    protected const string TEMPLATE_NAME = 'page.twig';

    protected const string TRANSLATION_KEY = 'symfony_mailer.test.not_in_glossary';

    protected const string LOCALE_NAME = 'en_US';

    protected SymfonyMailerBusinessTester $tester;

    /**
     * A Back Office page sends a mail with already rendered content and then renders its own template in the same request.
     * The translator the mailer registers on the shared application environment must translate that template.
     */
    public function testApplicationTemplateIsTranslatedAfterTheMailRendererIsResolvedWithoutRenderingAMail(): void
    {
        // Arrange
        $this->tester->setDependency(LocaleDependencyProvider::LOCALE_CURRENT, static::LOCALE_NAME);
        $twigEnvironment = new Environment(new ArrayLoader([
            static::TEMPLATE_NAME => sprintf("{{ '%s' | trans }}", static::TRANSLATION_KEY),
        ]));
        $this->tester->getContainer()->set(static::SERVICE_TWIG, $twigEnvironment);

        // Act
        (new SymfonyMailerBusinessFactory())->createSymfonyMailerAdapter();
        $renderedTemplate = $twigEnvironment->render(static::TEMPLATE_NAME);

        // Assert
        $this->assertSame(static::TRANSLATION_KEY, $renderedTemplate);
    }
}
