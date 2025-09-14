<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* themes/contrib/guesthouse_lite/templates/page.html.twig */
class __TwigTemplate_1b0f03c49263665d45657ee4a28f75f2 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 73
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "slideout", [], "any", false, false, true, 73)) {
            // line 74
            yield "  ";
            // line 75
            yield "  <div class=\"clearfix slideout ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["slideout_background_color"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["slideout_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["slideout_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
    ";
            // line 77
            yield "    <div class=\"clearfix slideout__container\">
      <div class=\"slideout__section\">
        ";
            // line 79
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "slideout", [], "any", false, false, true, 79), "html", null, true);
            yield "
      </div>
    </div>
    ";
            // line 83
            yield "  </div>
  ";
            // line 85
            yield "
  ";
            // line 87
            yield "  <button class=\"slideout-toggle slideout-toggle--fixed\"><i class=\"fa fa-bars\"></i></button>
  ";
        }
        // line 90
        yield "
";
        // line 92
        yield "<div class=\"page-container\">

  ";
        // line 94
        if (((((((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_first", [], "any", false, false, true, 94) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_second", [], "any", false, false, true, 94)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_first", [], "any", false, false, true, 94)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header", [], "any", false, false, true, 94)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_third", [], "any", false, false, true, 94)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_highlighted_first", [], "any", false, false, true, 94)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_highlighted_second", [], "any", false, false, true, 94))) {
            // line 95
            yield "    ";
            // line 96
            yield "    <div class=\"header-container\">

      ";
            // line 98
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_highlighted_first", [], "any", false, false, true, 98) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_highlighted_second", [], "any", false, false, true, 98))) {
                // line 99
                yield "        ";
                // line 100
                yield "        <div class=\"clearfix header-top-highlighted ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_highlighted_background_color"] ?? null), "html", null, true);
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["header_top_highlighted_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["header_top_highlighted_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
                yield "\">
          <div class=\"";
                // line 101
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_highlighted_layout_container"] ?? null), "html", null, true);
                yield "\">
            ";
                // line 103
                yield "            <div class=\"clearfix header-top-highlighted__container";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["header_top_highlighted_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
                yield "\"
              ";
                // line 104
                if ((($context["header_top_highlighted_animations"] ?? null) == "enabled")) {
                    // line 105
                    yield "                data-animate-effect=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_highlighted_animation_effect"] ?? null), "html", null, true);
                    yield "\"
              ";
                }
                // line 106
                yield ">
              <div class=\"row\">
                ";
                // line 108
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_highlighted_first", [], "any", false, false, true, 108)) {
                    // line 109
                    yield "                  <div class=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_highlighted_first_grid_class"] ?? null), "html", null, true);
                    yield "\">
                    ";
                    // line 111
                    yield "                    <div class=\"clearfix header-top-highlighted__section header-top-highlighted-first\">
                      ";
                    // line 112
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_highlighted_first", [], "any", false, false, true, 112), "html", null, true);
                    yield "
                    </div>
                    ";
                    // line 115
                    yield "                  </div>
                ";
                }
                // line 117
                yield "                ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_highlighted_second", [], "any", false, false, true, 117)) {
                    // line 118
                    yield "                  <div class=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_highlighted_second_grid_class"] ?? null), "html", null, true);
                    yield "\">
                    ";
                    // line 120
                    yield "                    <div class=\"clearfix header-top-highlighted__section header-top-highlighted-second\">
                      ";
                    // line 121
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_highlighted_second", [], "any", false, false, true, 121), "html", null, true);
                    yield "
                    </div>
                    ";
                    // line 124
                    yield "                  </div>
                ";
                }
                // line 126
                yield "              </div>
            </div>
            ";
                // line 129
                yield "          </div>
        </div>
        ";
                // line 132
                yield "      ";
            }
            // line 133
            yield "
      ";
            // line 134
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_first", [], "any", false, false, true, 134) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_second", [], "any", false, false, true, 134))) {
                // line 135
                yield "        ";
                // line 136
                yield "        <div class=\"clearfix header-top ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_background_color"] ?? null), "html", null, true);
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["header_top_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["header_top_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
                yield "\">
          <div class=\"";
                // line 137
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_layout_container"] ?? null), "html", null, true);
                yield "\">
            ";
                // line 139
                yield "            <div class=\"clearfix header-top__container";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["header_top_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
                yield "\"
              ";
                // line 140
                if ((($context["header_top_animations"] ?? null) == "enabled")) {
                    // line 141
                    yield "                data-animate-effect=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_animation_effect"] ?? null), "html", null, true);
                    yield "\"
              ";
                }
                // line 142
                yield ">
              <div class=\"row\">
                ";
                // line 144
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_first", [], "any", false, false, true, 144)) {
                    // line 145
                    yield "                  <div class=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_first_grid_class"] ?? null), "html", null, true);
                    yield "\">
                    ";
                    // line 147
                    yield "                    <div class=\"clearfix header-top__section header-top-first\">
                      ";
                    // line 148
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_first", [], "any", false, false, true, 148), "html", null, true);
                    yield "
                    </div>
                    ";
                    // line 151
                    yield "                  </div>
                ";
                }
                // line 153
                yield "                ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_second", [], "any", false, false, true, 153)) {
                    // line 154
                    yield "                  <div class=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_top_second_grid_class"] ?? null), "html", null, true);
                    yield "\">
                    ";
                    // line 156
                    yield "                    <div class=\"clearfix header-top__section header-top-second\">
                      ";
                    // line 157
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_top_second", [], "any", false, false, true, 157), "html", null, true);
                    yield "
                    </div>
                    ";
                    // line 160
                    yield "                  </div>
                ";
                }
                // line 162
                yield "              </div>
            </div>
            ";
                // line 165
                yield "          </div>
        </div>
        ";
                // line 168
                yield "      ";
            }
            // line 169
            yield "
      ";
            // line 170
            if (((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_first", [], "any", false, false, true, 170) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header", [], "any", false, false, true, 170)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_third", [], "any", false, false, true, 170))) {
                // line 171
                yield "        ";
                // line 172
                yield "        <header role=\"banner\" class=\"clearfix header ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_background_color"] ?? null), "html", null, true);
                yield " ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_layout_container_class"] ?? null), "html", null, true);
                yield " ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_layout_columns_class"] ?? null), "html", null, true);
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["header_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["header_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
                yield "\">
          <div class=\"";
                // line 173
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_layout_container"] ?? null), "html", null, true);
                yield "\">
            ";
                // line 175
                yield "            <div class=\"clearfix header__container\">
              <div class=\"row\">
                ";
                // line 177
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_third", [], "any", false, false, true, 177)) {
                    // line 178
                    yield "                  <div class=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_third_grid_class"] ?? null), "html", null, true);
                    yield "\">
                    ";
                    // line 180
                    yield "                    <div class=\"clearfix header__section header-third\">
                      ";
                    // line 181
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_third", [], "any", false, false, true, 181), "html", null, true);
                    yield "
                    </div>
                    ";
                    // line 184
                    yield "                  </div>
                ";
                }
                // line 186
                yield "                ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_first", [], "any", false, false, true, 186)) {
                    // line 187
                    yield "                  <div class=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_first_grid_class"] ?? null), "html", null, true);
                    yield "\">
                    ";
                    // line 189
                    yield "                    <div class=\"clearfix header__section header-first\">
                      ";
                    // line 190
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header_first", [], "any", false, false, true, 190), "html", null, true);
                    yield "
                    </div>
                    ";
                    // line 193
                    yield "                  </div>
                ";
                }
                // line 195
                yield "                ";
                if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header", [], "any", false, false, true, 195)) {
                    // line 196
                    yield "                  <div class=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_second_grid_class"] ?? null), "html", null, true);
                    yield "\">
                    ";
                    // line 198
                    yield "                    <div class=\"clearfix header__section header-second\">
                      ";
                    // line 199
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header", [], "any", false, false, true, 199), "html", null, true);
                    yield "
                    </div>
                    ";
                    // line 202
                    yield "                  </div>
                ";
                }
                // line 204
                yield "              </div>
            </div>
            ";
                // line 207
                yield "          </div>
        </header>
        ";
                // line 210
                yield "      ";
            }
            // line 211
            yield "
    </div>
    ";
            // line 214
            yield "  ";
        }
        // line 215
        yield "
  ";
        // line 216
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "banner", [], "any", false, false, true, 216)) {
            // line 217
            yield "    ";
            // line 218
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["banner_id"] ?? null)) ? ((("id=\"" . ($context["banner_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix banner ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["banner_background_color"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["banner_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["banner_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 219
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["banner_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 221
            yield "        <div class=\"clearfix banner__container\">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"banner__section\">
                ";
            // line 225
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "banner", [], "any", false, false, true, 225), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 231
            yield "      </div>
    </div>
    ";
            // line 234
            yield "  ";
        }
        // line 235
        yield "
  ";
        // line 236
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "system_messages", [], "any", false, false, true, 236)) {
            // line 237
            yield "    <div class=\"system-messages clearfix\">
      <div class=\"container\">
        <div class=\"row\">
          <div class=\"col-md-12\">
            ";
            // line 241
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "system_messages", [], "any", false, false, true, 241), "html", null, true);
            yield "
          </div>
        </div>
      </div>
    </div>
  ";
        }
        // line 247
        yield "
  ";
        // line 248
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_top", [], "any", false, false, true, 248)) {
            // line 249
            yield "    ";
            // line 250
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_top_id"] ?? null)) ? ((("id=\"" . ($context["content_top_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix content-top ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_top_background_color"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_top_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_top_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 251
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_top_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 253
            yield "        <div class=\"clearfix content-top__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["content_top_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 254
            if ((($context["content_top_animations"] ?? null) == "enabled")) {
                // line 255
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_top_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 256
            yield ">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"content-top__section\">
                ";
            // line 260
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_top", [], "any", false, false, true, 260), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 266
            yield "      </div>
    </div>
    ";
            // line 269
            yield "  ";
        }
        // line 270
        yield "
  ";
        // line 271
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_top_highlighted", [], "any", false, false, true, 271)) {
            // line 272
            yield "    ";
            // line 273
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_top_highlighted_id"] ?? null)) ? ((("id=\"" . ($context["content_top_highlighted_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix content-top-highlighted ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_top_highlighted_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_top_highlighted_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_top_highlighted_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_top_highlighted_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 274
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_top_highlighted_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 276
            yield "        <div class=\"clearfix content-top-highlighted__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["content_top_highlighted_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 277
            if ((($context["content_top_highlighted_animations"] ?? null) == "enabled")) {
                // line 278
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_top_highlighted_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 279
            yield ">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"content-top-highlighted__section\">
                ";
            // line 283
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_top_highlighted", [], "any", false, false, true, 283), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 289
            yield "      </div>
    </div>
    ";
            // line 292
            yield "  ";
        }
        // line 293
        yield "
  ";
        // line 295
        yield "  <div ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["main_content_id"] ?? null)) ? ((("id=\"" . ($context["main_content_id"] ?? null)) . "\"")) : ("")));
        yield " class=\"clearfix main-content region--dark-typography region--white-background  ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["main_content_separator"] ?? null), "html", null, true);
        yield "\">
    <div class=\"container\">
      <div class=\"clearfix main-content__container\">
        <div class=\"row\">
          ";
        // line 299
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 299) &&  !CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "is_node", [], "any", false, false, true, 299))) {
            // line 300
            yield "            <aside class=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sidebar_first_grid_class"] ?? null), "html", null, true);
            yield "\">
              ";
            // line 302
            yield "              <section class=\"sidebar__section sidebar-first clearfix";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["sidebar_first_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sidebar_first_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sidebar_first_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\"
                ";
            // line 303
            if ((($context["sidebar_first_animations"] ?? null) == "enabled")) {
                // line 304
                yield "                  data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sidebar_first_animation_effect"] ?? null), "html", null, true);
                yield "\"
                ";
            }
            // line 305
            yield ">
                ";
            // line 306
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 306), "html", null, true);
            yield "
              </section>
              ";
            // line 309
            yield "            </aside>
          ";
        }
        // line 311
        yield "          <section class=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["main_grid_class"] ?? null), "html", null, true);
        yield "\">
            ";
        // line 313
        yield "            <div class=\"clearfix main-content__section";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["main_content_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["main_content_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["main_content_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
        yield "\"
              ";
        // line 314
        if ((($context["main_content_animations"] ?? null) == "enabled")) {
            // line 315
            yield "                data-animate-effect=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["main_content_animation_effect"] ?? null), "html", null, true);
            yield "\"
              ";
        }
        // line 316
        yield ">
              ";
        // line 317
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 317)) {
            // line 318
            yield "                ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 318), "html", null, true);
            yield "
              ";
        }
        // line 320
        yield "            </div>
            ";
        // line 322
        yield "          </section>
          ";
        // line 323
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 323) && CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "is_node", [], "any", false, false, true, 323))) {
            // line 324
            yield "            <aside class=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sidebar_first_grid_class"] ?? null), "html", null, true);
            yield "\">
              ";
            // line 326
            yield "              <section class=\"sidebar__section sidebar-first clearfix";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["sidebar_first_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sidebar_first_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sidebar_first_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\"
                ";
            // line 327
            if ((($context["sidebar_first_animations"] ?? null) == "enabled")) {
                // line 328
                yield "                  data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sidebar_first_animation_effect"] ?? null), "html", null, true);
                yield "\"
                ";
            }
            // line 329
            yield ">
                ";
            // line 330
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 330), "html", null, true);
            yield "
              </section>
              ";
            // line 333
            yield "            </aside>
          ";
        }
        // line 335
        yield "          ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 335)) {
            // line 336
            yield "            <aside class=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sidebar_second_grid_class"] ?? null), "html", null, true);
            yield "\">
              ";
            // line 338
            yield "              <section class=\"sidebar__section sidebar-second clearfix";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["sidebar_second_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sidebar_second_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sidebar_second_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\"
                ";
            // line 339
            if ((($context["sidebar_second_animations"] ?? null) == "enabled")) {
                // line 340
                yield "                  data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sidebar_second_animation_effect"] ?? null), "html", null, true);
                yield "\"
                ";
            }
            // line 341
            yield ">
                ";
            // line 342
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 342), "html", null, true);
            yield "
              </section>
              ";
            // line 345
            yield "            </aside>
          ";
        }
        // line 347
        yield "        </div>
        ";
        // line 348
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom", [], "any", false, false, true, 348)) {
            // line 349
            yield "          <div class=\"row\">
            <div class=\"col-xs-12\">
                <div class=\"
                  clearfix
                  main-content__section
                  ";
            // line 354
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["main_content_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "
                  ";
            // line 355
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["main_content_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield "
                  ";
            // line 356
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["main_content_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\"
                  ";
            // line 357
            if ((($context["main_content_animations"] ?? null) == "enabled")) {
                // line 358
                yield "                    data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["main_content_animation_effect"] ?? null), "html", null, true);
                yield "\"
                  ";
            }
            // line 360
            yield "                >
                ";
            // line 361
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom", [], "any", false, false, true, 361), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        ";
        }
        // line 366
        yield "      </div>
    </div>
  </div>
  ";
        // line 370
        yield "
  ";
        // line 371
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom_first", [], "any", false, false, true, 371) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom_second", [], "any", false, false, true, 371))) {
            // line 372
            yield "    ";
            // line 373
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_bottom_id"] ?? null)) ? ((("id=\"" . ($context["content_bottom_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix content-bottom ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_bottom_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_bottom_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_bottom_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["content_bottom_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 374
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_bottom_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 376
            yield "        <div class=\"clearfix content-bottom__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["content_bottom_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 377
            if ((($context["content_bottom_animations"] ?? null) == "enabled")) {
                // line 378
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_bottom_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 379
            yield ">
          <div class=\"row\">
            ";
            // line 381
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom_first", [], "any", false, false, true, 381)) {
                // line 382
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_bottom_first_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 384
                yield "                <div class=\"clearfix content-bottom__section content-bottom-first\">
                  ";
                // line 385
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom_first", [], "any", false, false, true, 385), "html", null, true);
                yield "
                </div>
                ";
                // line 388
                yield "              </div>
            ";
            }
            // line 390
            yield "            ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom_second", [], "any", false, false, true, 390)) {
                // line 391
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["content_bottom_second_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 393
                yield "                <div class=\"clearfix content-bottom__section content-bottom-second\">
                  ";
                // line 394
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content_bottom_second", [], "any", false, false, true, 394), "html", null, true);
                yield "
                </div>
                ";
                // line 397
                yield "              </div>
            ";
            }
            // line 399
            yield "          </div>
        </div>
        ";
            // line 402
            yield "      </div>
    </div>
    ";
            // line 405
            yield "  ";
        }
        // line 406
        yield "
  ";
        // line 407
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "featured_top", [], "any", false, false, true, 407)) {
            // line 408
            yield "    ";
            // line 409
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_top_id"] ?? null)) ? ((("id=\"" . ($context["featured_top_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix featured-top ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_top_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_top_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_top_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_top_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 410
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_top_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 412
            yield "        <div class=\"clearfix featured-top__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["featured_top_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 413
            if ((($context["featured_top_animations"] ?? null) == "enabled")) {
                // line 414
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_top_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 415
            yield ">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"clearfix featured-top__section\">
                ";
            // line 419
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "featured_top", [], "any", false, false, true, 419), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 425
            yield "      </div>
    </div>
    ";
            // line 428
            yield "  ";
        }
        // line 429
        yield "
  ";
        // line 430
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "featured", [], "any", false, false, true, 430)) {
            // line 431
            yield "    ";
            // line 432
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_id"] ?? null)) ? ((("id=\"" . ($context["featured_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix featured ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 433
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 435
            yield "        <div class=\"clearfix featured__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["featured_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 436
            if ((($context["featured_animations"] ?? null) == "enabled")) {
                // line 437
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 438
            yield ">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"clearfix featured__section\">
                ";
            // line 442
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "featured", [], "any", false, false, true, 442), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 448
            yield "      </div>
    </div>
    ";
            // line 451
            yield "  ";
        }
        // line 452
        yield "
  ";
        // line 453
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "featured_bottom", [], "any", false, false, true, 453)) {
            // line 454
            yield "    ";
            // line 455
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_bottom_id"] ?? null)) ? ((("id=\"" . ($context["featured_bottom_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix featured-bottom ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_bottom_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_bottom_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_bottom_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["featured_bottom_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 456
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_bottom_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 458
            yield "        <div class=\"clearfix featured-bottom__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["featured_bottom_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 459
            if ((($context["featured_bottom_animations"] ?? null) == "enabled")) {
                // line 460
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["featured_bottom_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 461
            yield ">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"clearfix featured-bottom__section\">
                ";
            // line 465
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "featured_bottom", [], "any", false, false, true, 465), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 471
            yield "      </div>
    </div>
    ";
            // line 474
            yield "  ";
        }
        // line 475
        yield "
  ";
        // line 476
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sub_featured", [], "any", false, false, true, 476)) {
            // line 477
            yield "    ";
            // line 478
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sub_featured_id"] ?? null)) ? ((("id=\"" . ($context["sub_featured_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix sub-featured ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sub_featured_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sub_featured_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sub_featured_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["sub_featured_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 479
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sub_featured_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 481
            yield "        <div class=\"clearfix sub-featured__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["sub_featured_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 482
            if ((($context["sub_featured_animations"] ?? null) == "enabled")) {
                // line 483
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sub_featured_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 484
            yield ">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"clearfix sub-featured__section\">
                ";
            // line 488
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sub_featured", [], "any", false, false, true, 488), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 494
            yield "      </div>
    </div>
    ";
            // line 497
            yield "  ";
        }
        // line 498
        yield "
  ";
        // line 499
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted_top", [], "any", false, false, true, 499)) {
            // line 500
            yield "    ";
            // line 501
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["highlighted_top_id"] ?? null)) ? ((("id=\"" . ($context["highlighted_top_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix highlighted-top ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["highlighted_top_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["highlighted_top_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["highlighted_top_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["highlighted_top_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 502
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["highlighted_top_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 504
            yield "        <div class=\"clearfix highlighted-top__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["highlighted_top_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 505
            if ((($context["highlighted_top_animations"] ?? null) == "enabled")) {
                // line 506
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["highlighted_top_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 507
            yield ">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"clearfix highlighted-top__section\">
                ";
            // line 511
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted_top", [], "any", false, false, true, 511), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 517
            yield "      </div>
    </div>
    ";
            // line 520
            yield "  ";
        }
        // line 521
        yield "
  ";
        // line 522
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 522)) {
            // line 523
            yield "    ";
            // line 524
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["highlighted_id"] ?? null)) ? ((("id=\"" . ($context["highlighted_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix highlighted ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["highlighted_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["highlighted_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["highlighted_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["highlighted_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 525
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["highlighted_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 527
            yield "        <div class=\"clearfix highlighted__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["highlighted_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 528
            if ((($context["highlighted_animations"] ?? null) == "enabled")) {
                // line 529
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["highlighted_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 530
            yield ">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"clearfix highlighted__section\">
                ";
            // line 534
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 534), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 540
            yield "      </div>
    </div>
    ";
            // line 543
            yield "  ";
        }
        // line 544
        yield "
  ";
        // line 545
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_top_first", [], "any", false, false, true, 545) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_top_second", [], "any", false, false, true, 545))) {
            // line 546
            yield "    ";
            // line 547
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_top_id"] ?? null)) ? ((("id=\"" . ($context["footer_top_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix footer-top ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_top_regions"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_top_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_top_separator"] ?? null), "html", null, true);
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_top_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_top_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 548
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_top_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 550
            yield "        <div class=\"clearfix footer-top__container";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["footer_top_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
            yield "\"
          ";
            // line 551
            if ((($context["footer_top_animations"] ?? null) == "enabled")) {
                // line 552
                yield "            data-animate-effect=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_top_animation_effect"] ?? null), "html", null, true);
                yield "\"
          ";
            }
            // line 553
            yield ">
          <div class=\"row\">
            ";
            // line 555
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_top_first", [], "any", false, false, true, 555)) {
                // line 556
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_top_first_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 558
                yield "                <div class=\"clearfix footer-top__section footer-top-first\">
                  ";
                // line 559
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_top_first", [], "any", false, false, true, 559), "html", null, true);
                yield "
                </div>
                ";
                // line 562
                yield "              </div>
            ";
            }
            // line 564
            yield "            ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_top_second", [], "any", false, false, true, 564)) {
                // line 565
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_top_second_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 567
                yield "                <div class=\"clearfix footer-top__section footer-top-second\">
                  ";
                // line 568
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_top_second", [], "any", false, false, true, 568), "html", null, true);
                yield "
                </div>
                ";
                // line 571
                yield "              </div>
            ";
            }
            // line 573
            yield "          </div>
        </div>
        ";
            // line 576
            yield "      </div>
    </div>
    ";
            // line 579
            yield "  ";
        }
        // line 580
        yield "
  ";
        // line 581
        if (((((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_first", [], "any", false, false, true, 581) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_second", [], "any", false, false, true, 581)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_third", [], "any", false, false, true, 581)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_fourth", [], "any", false, false, true, 581)) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_fifth", [], "any", false, false, true, 581))) {
            // line 582
            yield "    ";
            // line 583
            yield "    <footer ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_id"] ?? null)) ? ((("id=\"" . ($context["footer_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix footer ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_separator"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 584
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_layout_container"] ?? null), "html", null, true);
            yield "\">
        <div class=\"clearfix footer__container\">
          <div class=\"row\">
            ";
            // line 587
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_first", [], "any", false, false, true, 587)) {
                // line 588
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_first_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 590
                yield "                <div class=\"clearfix footer__section footer-first";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["footer_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
                yield "\"
                  ";
                // line 591
                if ((($context["footer_animations"] ?? null) == "enabled")) {
                    // line 592
                    yield "                    data-animate-effect=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_animation_effect"] ?? null), "html", null, true);
                    yield "\"
                  ";
                }
                // line 593
                yield ">
                  ";
                // line 594
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_first", [], "any", false, false, true, 594), "html", null, true);
                yield "
                </div>
                ";
                // line 597
                yield "              </div>
            ";
            }
            // line 599
            yield "            ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_second", [], "any", false, false, true, 599)) {
                // line 600
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_second_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 602
                yield "                <div class=\"clearfix footer__section footer-second";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["footer_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
                yield "\"
                  ";
                // line 603
                if ((($context["footer_animations"] ?? null) == "enabled")) {
                    // line 604
                    yield "                    data-animate-effect=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_animation_effect"] ?? null), "html", null, true);
                    yield "\"
                  ";
                }
                // line 605
                yield ">
                  ";
                // line 606
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_second", [], "any", false, false, true, 606), "html", null, true);
                yield "
                </div>
                ";
                // line 609
                yield "              </div>
            ";
            }
            // line 611
            yield "            <div class=\"clearfix ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_4_columns_clearfix_first"] ?? null), "html", null, true);
            yield "\"></div>
            ";
            // line 612
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_third", [], "any", false, false, true, 612)) {
                // line 613
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_third_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 615
                yield "                <div class=\"clearfix footer__section footer-third";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["footer_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
                yield "\"
                  ";
                // line 616
                if ((($context["footer_animations"] ?? null) == "enabled")) {
                    // line 617
                    yield "                    data-animate-effect=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_animation_effect"] ?? null), "html", null, true);
                    yield "\"
                  ";
                }
                // line 618
                yield ">
                  ";
                // line 619
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_third", [], "any", false, false, true, 619), "html", null, true);
                yield "
                </div>
                ";
                // line 622
                yield "              </div>
            ";
            }
            // line 624
            yield "            <div class=\"clearfix ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_4_columns_clearfix_second"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_5_columns_clearfix"] ?? null), "html", null, true);
            yield "\"></div>
            ";
            // line 625
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_fourth", [], "any", false, false, true, 625)) {
                // line 626
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_fourth_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 628
                yield "                <div class=\"clearfix footer__section footer-fourth";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["footer_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
                yield "\"
                  ";
                // line 629
                if ((($context["footer_animations"] ?? null) == "enabled")) {
                    // line 630
                    yield "                    data-animate-effect=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_animation_effect"] ?? null), "html", null, true);
                    yield "\"
                  ";
                }
                // line 631
                yield ">
                  ";
                // line 632
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_fourth", [], "any", false, false, true, 632), "html", null, true);
                yield "
                </div>
                ";
                // line 635
                yield "              </div>
            ";
            }
            // line 637
            yield "            ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_fifth", [], "any", false, false, true, 637)) {
                // line 638
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_fifth_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 640
                yield "                <div class=\"clearfix footer__section footer-fifth";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar((((($context["footer_animations"] ?? null) == "enabled")) ? (" mt-no-opacity") : ("")));
                yield "\"
                  ";
                // line 641
                if ((($context["footer_animations"] ?? null) == "enabled")) {
                    // line 642
                    yield "                    data-animate-effect=\"";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_animation_effect"] ?? null), "html", null, true);
                    yield "\"
                  ";
                }
                // line 643
                yield ">
                  ";
                // line 644
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_fifth", [], "any", false, false, true, 644), "html", null, true);
                yield "
                </div>
                ";
                // line 647
                yield "              </div>
            ";
            }
            // line 649
            yield "          </div>
        </div>
      </div>
    </footer>
    ";
            // line 654
            yield "  ";
        }
        // line 655
        yield "
  ";
        // line 656
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_bottom", [], "any", false, false, true, 656)) {
            // line 657
            yield "    ";
            // line 658
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_bottom_id"] ?? null)) ? ((("id=\"" . ($context["footer_bottom_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix footer-bottom ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_bottom_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_bottom_separator"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_bottom_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["footer_bottom_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 659
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["footer_bottom_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 661
            yield "        <div class=\"clearfix footer-bottom__container\">
          <div class=\"row\">
            <div class=\"col-md-12\">
              <div class=\"clearfix footer-bottom__section\">
                ";
            // line 665
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_bottom", [], "any", false, false, true, 665), "html", null, true);
            yield "
              </div>
            </div>
          </div>
        </div>
        ";
            // line 671
            yield "      </div>
    </div>
    ";
            // line 674
            yield "  ";
        }
        // line 675
        yield "
  ";
        // line 676
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sub_footer_first", [], "any", false, false, true, 676) || CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 676))) {
            // line 677
            yield "    ";
            // line 678
            yield "    <div ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["subfooter_id"] ?? null)) ? ((("id=\"" . ($context["subfooter_id"] ?? null)) . "\"")) : ("")));
            yield " class=\"clearfix subfooter ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["subfooter_background_color"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["subfooter_separator"] ?? null), "html", null, true);
            yield " ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["subfooter_bottom_blocks_paddings"] ?? null)) ? (" region--no-block-paddings") : ("")));
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(((($context["subfooter_bottom_region_paddings"] ?? null)) ? (" region--no-paddings") : ("")));
            yield "\">
      <div class=\"";
            // line 679
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["subfooter_layout_container"] ?? null), "html", null, true);
            yield "\">
        ";
            // line 681
            yield "        <div class=\"clearfix subfooter__container\">
          <div class=\"row\">
            ";
            // line 683
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sub_footer_first", [], "any", false, false, true, 683)) {
                // line 684
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["subfooter_first_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 686
                yield "                <div class=\"clearfix subfooter__section subfooter-first\">
                  ";
                // line 687
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sub_footer_first", [], "any", false, false, true, 687), "html", null, true);
                yield "
                </div>
                ";
                // line 690
                yield "              </div>
            ";
            }
            // line 692
            yield "            ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 692)) {
                // line 693
                yield "              <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["subfooter_second_grid_class"] ?? null), "html", null, true);
                yield "\">
                ";
                // line 695
                yield "                <div class=\"clearfix subfooter__section subfooter-second\">
                  ";
                // line 696
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 696), "html", null, true);
                yield "
                </div>
                ";
                // line 699
                yield "              </div>
            ";
            }
            // line 701
            yield "          </div>
        </div>
        ";
            // line 704
            yield "      </div>
    </div>
    ";
            // line 707
            yield "  ";
        }
        // line 708
        yield "
  ";
        // line 709
        if (($context["scroll_to_top_display"] ?? null)) {
            // line 710
            yield "  ";
            // line 711
            yield "    <div class=\"to-top\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["scroll_to_top_text"] ?? null), "html", null, true);
            yield "</div>
  ";
            // line 713
            yield "  ";
        }
        // line 714
        yield "
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["page", "slideout_background_color", "slideout_blocks_paddings", "slideout_region_paddings", "header_top_highlighted_background_color", "header_top_highlighted_blocks_paddings", "header_top_highlighted_region_paddings", "header_top_highlighted_layout_container", "header_top_highlighted_animations", "header_top_highlighted_animation_effect", "header_top_highlighted_first_grid_class", "header_top_highlighted_second_grid_class", "header_top_background_color", "header_top_blocks_paddings", "header_top_region_paddings", "header_top_layout_container", "header_top_animations", "header_top_animation_effect", "header_top_first_grid_class", "header_top_second_grid_class", "header_background_color", "header_layout_container_class", "header_layout_columns_class", "header_blocks_paddings", "header_region_paddings", "header_layout_container", "header_third_grid_class", "header_first_grid_class", "header_second_grid_class", "banner_id", "banner_background_color", "banner_blocks_paddings", "banner_region_paddings", "banner_layout_container", "content_top_id", "content_top_background_color", "content_top_blocks_paddings", "content_top_region_paddings", "content_top_layout_container", "content_top_animations", "content_top_animation_effect", "content_top_highlighted_id", "content_top_highlighted_background_color", "content_top_highlighted_separator", "content_top_highlighted_blocks_paddings", "content_top_highlighted_region_paddings", "content_top_highlighted_layout_container", "content_top_highlighted_animations", "content_top_highlighted_animation_effect", "main_content_id", "main_content_separator", "sidebar_first_grid_class", "sidebar_first_animations", "sidebar_first_blocks_paddings", "sidebar_first_region_paddings", "sidebar_first_animation_effect", "main_grid_class", "main_content_animations", "main_content_blocks_paddings", "main_content_region_paddings", "main_content_animation_effect", "sidebar_second_grid_class", "sidebar_second_animations", "sidebar_second_blocks_paddings", "sidebar_second_region_paddings", "sidebar_second_animation_effect", "content_bottom_id", "content_bottom_background_color", "content_bottom_separator", "content_bottom_blocks_paddings", "content_bottom_region_paddings", "content_bottom_layout_container", "content_bottom_animations", "content_bottom_animation_effect", "content_bottom_first_grid_class", "content_bottom_second_grid_class", "featured_top_id", "featured_top_background_color", "featured_top_separator", "featured_top_blocks_paddings", "featured_top_region_paddings", "featured_top_layout_container", "featured_top_animations", "featured_top_animation_effect", "featured_id", "featured_background_color", "featured_separator", "featured_blocks_paddings", "featured_region_paddings", "featured_layout_container", "featured_animations", "featured_animation_effect", "featured_bottom_id", "featured_bottom_background_color", "featured_bottom_separator", "featured_bottom_blocks_paddings", "featured_bottom_region_paddings", "featured_bottom_layout_container", "featured_bottom_animations", "featured_bottom_animation_effect", "sub_featured_id", "sub_featured_background_color", "sub_featured_separator", "sub_featured_blocks_paddings", "sub_featured_region_paddings", "sub_featured_layout_container", "sub_featured_animations", "sub_featured_animation_effect", "highlighted_top_id", "highlighted_top_background_color", "highlighted_top_separator", "highlighted_top_blocks_paddings", "highlighted_top_region_paddings", "highlighted_top_layout_container", "highlighted_top_animations", "highlighted_top_animation_effect", "highlighted_id", "highlighted_background_color", "highlighted_separator", "highlighted_blocks_paddings", "highlighted_region_paddings", "highlighted_layout_container", "highlighted_animations", "highlighted_animation_effect", "footer_top_id", "footer_top_regions", "footer_top_background_color", "footer_top_separator", "footer_top_blocks_paddings", "footer_top_region_paddings", "footer_top_layout_container", "footer_top_animations", "footer_top_animation_effect", "footer_top_first_grid_class", "footer_top_second_grid_class", "footer_id", "footer_background_color", "footer_separator", "footer_blocks_paddings", "footer_region_paddings", "footer_layout_container", "footer_first_grid_class", "footer_animations", "footer_animation_effect", "footer_second_grid_class", "footer_4_columns_clearfix_first", "footer_third_grid_class", "footer_4_columns_clearfix_second", "footer_5_columns_clearfix", "footer_fourth_grid_class", "footer_fifth_grid_class", "footer_bottom_id", "footer_bottom_background_color", "footer_bottom_separator", "footer_bottom_blocks_paddings", "footer_bottom_region_paddings", "footer_bottom_layout_container", "subfooter_id", "subfooter_background_color", "subfooter_separator", "subfooter_bottom_blocks_paddings", "subfooter_bottom_region_paddings", "subfooter_layout_container", "subfooter_first_grid_class", "subfooter_second_grid_class", "scroll_to_top_display", "scroll_to_top_text"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/contrib/guesthouse_lite/templates/page.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  1592 => 714,  1589 => 713,  1584 => 711,  1582 => 710,  1580 => 709,  1577 => 708,  1574 => 707,  1570 => 704,  1566 => 701,  1562 => 699,  1557 => 696,  1554 => 695,  1549 => 693,  1546 => 692,  1542 => 690,  1537 => 687,  1534 => 686,  1529 => 684,  1527 => 683,  1523 => 681,  1519 => 679,  1507 => 678,  1505 => 677,  1503 => 676,  1500 => 675,  1497 => 674,  1493 => 671,  1485 => 665,  1479 => 661,  1475 => 659,  1463 => 658,  1461 => 657,  1459 => 656,  1456 => 655,  1453 => 654,  1447 => 649,  1443 => 647,  1438 => 644,  1435 => 643,  1429 => 642,  1427 => 641,  1422 => 640,  1417 => 638,  1414 => 637,  1410 => 635,  1405 => 632,  1402 => 631,  1396 => 630,  1394 => 629,  1389 => 628,  1384 => 626,  1382 => 625,  1375 => 624,  1371 => 622,  1366 => 619,  1363 => 618,  1357 => 617,  1355 => 616,  1350 => 615,  1345 => 613,  1343 => 612,  1338 => 611,  1334 => 609,  1329 => 606,  1326 => 605,  1320 => 604,  1318 => 603,  1313 => 602,  1308 => 600,  1305 => 599,  1301 => 597,  1296 => 594,  1293 => 593,  1287 => 592,  1285 => 591,  1280 => 590,  1275 => 588,  1273 => 587,  1267 => 584,  1255 => 583,  1253 => 582,  1251 => 581,  1248 => 580,  1245 => 579,  1241 => 576,  1237 => 573,  1233 => 571,  1228 => 568,  1225 => 567,  1220 => 565,  1217 => 564,  1213 => 562,  1208 => 559,  1205 => 558,  1200 => 556,  1198 => 555,  1194 => 553,  1188 => 552,  1186 => 551,  1181 => 550,  1177 => 548,  1164 => 547,  1162 => 546,  1160 => 545,  1157 => 544,  1154 => 543,  1150 => 540,  1142 => 534,  1136 => 530,  1130 => 529,  1128 => 528,  1123 => 527,  1119 => 525,  1108 => 524,  1106 => 523,  1104 => 522,  1101 => 521,  1098 => 520,  1094 => 517,  1086 => 511,  1080 => 507,  1074 => 506,  1072 => 505,  1067 => 504,  1063 => 502,  1052 => 501,  1050 => 500,  1048 => 499,  1045 => 498,  1042 => 497,  1038 => 494,  1030 => 488,  1024 => 484,  1018 => 483,  1016 => 482,  1011 => 481,  1007 => 479,  996 => 478,  994 => 477,  992 => 476,  989 => 475,  986 => 474,  982 => 471,  974 => 465,  968 => 461,  962 => 460,  960 => 459,  955 => 458,  951 => 456,  940 => 455,  938 => 454,  936 => 453,  933 => 452,  930 => 451,  926 => 448,  918 => 442,  912 => 438,  906 => 437,  904 => 436,  899 => 435,  895 => 433,  884 => 432,  882 => 431,  880 => 430,  877 => 429,  874 => 428,  870 => 425,  862 => 419,  856 => 415,  850 => 414,  848 => 413,  843 => 412,  839 => 410,  828 => 409,  826 => 408,  824 => 407,  821 => 406,  818 => 405,  814 => 402,  810 => 399,  806 => 397,  801 => 394,  798 => 393,  793 => 391,  790 => 390,  786 => 388,  781 => 385,  778 => 384,  773 => 382,  771 => 381,  767 => 379,  761 => 378,  759 => 377,  754 => 376,  750 => 374,  739 => 373,  737 => 372,  735 => 371,  732 => 370,  727 => 366,  719 => 361,  716 => 360,  710 => 358,  708 => 357,  704 => 356,  700 => 355,  696 => 354,  689 => 349,  687 => 348,  684 => 347,  680 => 345,  675 => 342,  672 => 341,  666 => 340,  664 => 339,  657 => 338,  652 => 336,  649 => 335,  645 => 333,  640 => 330,  637 => 329,  631 => 328,  629 => 327,  622 => 326,  617 => 324,  615 => 323,  612 => 322,  609 => 320,  603 => 318,  601 => 317,  598 => 316,  592 => 315,  590 => 314,  583 => 313,  578 => 311,  574 => 309,  569 => 306,  566 => 305,  560 => 304,  558 => 303,  551 => 302,  546 => 300,  544 => 299,  534 => 295,  531 => 293,  528 => 292,  524 => 289,  516 => 283,  510 => 279,  504 => 278,  502 => 277,  497 => 276,  493 => 274,  482 => 273,  480 => 272,  478 => 271,  475 => 270,  472 => 269,  468 => 266,  460 => 260,  454 => 256,  448 => 255,  446 => 254,  441 => 253,  437 => 251,  428 => 250,  426 => 249,  424 => 248,  421 => 247,  412 => 241,  406 => 237,  404 => 236,  401 => 235,  398 => 234,  394 => 231,  386 => 225,  380 => 221,  376 => 219,  367 => 218,  365 => 217,  363 => 216,  360 => 215,  357 => 214,  353 => 211,  350 => 210,  346 => 207,  342 => 204,  338 => 202,  333 => 199,  330 => 198,  325 => 196,  322 => 195,  318 => 193,  313 => 190,  310 => 189,  305 => 187,  302 => 186,  298 => 184,  293 => 181,  290 => 180,  285 => 178,  283 => 177,  279 => 175,  275 => 173,  264 => 172,  262 => 171,  260 => 170,  257 => 169,  254 => 168,  250 => 165,  246 => 162,  242 => 160,  237 => 157,  234 => 156,  229 => 154,  226 => 153,  222 => 151,  217 => 148,  214 => 147,  209 => 145,  207 => 144,  203 => 142,  197 => 141,  195 => 140,  190 => 139,  186 => 137,  179 => 136,  177 => 135,  175 => 134,  172 => 133,  169 => 132,  165 => 129,  161 => 126,  157 => 124,  152 => 121,  149 => 120,  144 => 118,  141 => 117,  137 => 115,  132 => 112,  129 => 111,  124 => 109,  122 => 108,  118 => 106,  112 => 105,  110 => 104,  105 => 103,  101 => 101,  94 => 100,  92 => 99,  90 => 98,  86 => 96,  84 => 95,  82 => 94,  78 => 92,  75 => 90,  71 => 87,  68 => 85,  65 => 83,  59 => 79,  55 => 77,  48 => 75,  46 => 74,  44 => 73,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/contrib/guesthouse_lite/templates/page.html.twig", "/opt/lampp/htdocs/project/drupal/themes/contrib/guesthouse_lite/templates/page.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 73];
        static $filters = ["escape" => 75, "raw" => 218];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['if'],
                ['escape', 'raw'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
