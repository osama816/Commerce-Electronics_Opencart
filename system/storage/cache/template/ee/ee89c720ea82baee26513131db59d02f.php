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

/* design/theme_history.twig */
class __TwigTemplate_8d980d29fdbd2231391eb1ceca7782ae extends Template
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
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<div class=\"table-responsive\">
  <table class=\"table table-bordered\">
    <thead>
      <tr>
        <td class=\"text-left\">";
        // line 5
        yield ($context["column_store"] ?? null);
        yield "</td>
        <td class=\"text-left\">";
        // line 6
        yield ($context["column_route"] ?? null);
        yield "</td>
        <td class=\"text-left\">";
        // line 7
        yield ($context["column_theme"] ?? null);
        yield "</td>
        <td class=\"text-left\">";
        // line 8
        yield ($context["column_date_added"] ?? null);
        yield "</td>
        <td class=\"text-right\">";
        // line 9
        yield ($context["column_action"] ?? null);
        yield "</td>
      </tr>
    </thead>
    <tbody>
    ";
        // line 13
        if ((($tmp = ($context["histories"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 14
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["histories"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["history"]) {
                // line 15
                yield "    <tr>
      <td class=\"text-left\">";
                // line 16
                yield CoreExtension::getAttribute($this->env, $this->source, $context["history"], "store", [], "any", false, false, false, 16);
                yield "
      <input type=\"hidden\" name=\"store_id\" value=\"";
                // line 17
                yield CoreExtension::getAttribute($this->env, $this->source, $context["history"], "store_id", [], "any", false, false, false, 17);
                yield "\" /></td>
      <td class=\"text-left\">";
                // line 18
                yield CoreExtension::getAttribute($this->env, $this->source, $context["history"], "route", [], "any", false, false, false, 18);
                yield "
      <input type=\"hidden\" name=\"path\" value=\"";
                // line 19
                yield CoreExtension::getAttribute($this->env, $this->source, $context["history"], "route", [], "any", false, false, false, 19);
                yield "\" /></td>
      <td class=\"text-left\">";
                // line 20
                yield CoreExtension::getAttribute($this->env, $this->source, $context["history"], "theme", [], "any", false, false, false, 20);
                yield "</td>
      <td class=\"text-left\">";
                // line 21
                yield CoreExtension::getAttribute($this->env, $this->source, $context["history"], "date_added", [], "any", false, false, false, 21);
                yield "</td>
      <td class=\"text-right\"><a href=\"";
                // line 22
                yield CoreExtension::getAttribute($this->env, $this->source, $context["history"], "edit", [], "any", false, false, false, 22);
                yield "\" data-toggle=\"tooltip\" title=\"";
                yield ($context["button_edit"] ?? null);
                yield "\" class=\"btn btn-primary\"><i class=\"fa fa-pencil\"></i></a> <a href=\"";
                yield CoreExtension::getAttribute($this->env, $this->source, $context["history"], "delete", [], "any", false, false, false, 22);
                yield "\" data-loading-text=\"";
                yield ($context["text_loading"] ?? null);
                yield "\" data-toggle=\"tooltip\" title=\"";
                yield ($context["button_delete"] ?? null);
                yield "\" class=\"btn btn-danger\"><i class=\"fa fa fa-trash-o\"></i></a></td>
    </tr>
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['history'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 25
            yield "    ";
        } else {
            // line 26
            yield "    <tr>
      <td class=\"text-center\" colspan=\"5\">";
            // line 27
            yield ($context["text_no_results"] ?? null);
            yield "</td>
    </tr>
    ";
        }
        // line 30
        yield "    </tbody>
  </table>
</div>
<div class=\"row\">
  <div class=\"col-sm-6 text-left\">";
        // line 34
        yield ($context["pagination"] ?? null);
        yield "</div>
  <div class=\"col-sm-6 text-right\">";
        // line 35
        yield ($context["results"] ?? null);
        yield "</div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "design/theme_history.twig";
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
        return array (  144 => 35,  140 => 34,  134 => 30,  128 => 27,  125 => 26,  122 => 25,  105 => 22,  101 => 21,  97 => 20,  93 => 19,  89 => 18,  85 => 17,  81 => 16,  78 => 15,  73 => 14,  71 => 13,  64 => 9,  60 => 8,  56 => 7,  52 => 6,  48 => 5,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "design/theme_history.twig", "");
    }
}
