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

/* localisation/tax_class_form.twig */
class __TwigTemplate_fa9d8d8e98cd2e96c3cb24f7fa4adcf8 extends Template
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
        yield ($context["header"] ?? null);
        yield ($context["column_left"] ?? null);
        yield "
<div id=\"content\">
  <div class=\"page-header\">
    <div class=\"container-fluid\">
      <div class=\"pull-right\">
        <button type=\"submit\" form=\"form-tax-class\" data-toggle=\"tooltip\" title=\"";
        // line 6
        yield ($context["button_save"] ?? null);
        yield "\" class=\"btn btn-primary\"><i class=\"fa fa-save\"></i></button>
        <a href=\"";
        // line 7
        yield ($context["cancel"] ?? null);
        yield "\" data-toggle=\"tooltip\" title=\"";
        yield ($context["button_cancel"] ?? null);
        yield "\" class=\"btn btn-default\"><i class=\"fa fa-reply\"></i></a></div>
      <h1>";
        // line 8
        yield ($context["heading_title"] ?? null);
        yield "</h1>
      <ul class=\"breadcrumb\">
        ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["breadcrumbs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 11
            yield "        <li><a href=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 11);
            yield "\">";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 11);
            yield "</a></li>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['breadcrumb'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 13
        yield "      </ul>
    </div>
  </div>
  <div class=\"container-fluid\"> ";
        // line 16
        if ((($tmp = ($context["error_warning"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 17
            yield "    <div class=\"alert alert-danger alert-dismissible\"><i class=\"fa fa-exclamation-circle\"></i> ";
            yield ($context["error_warning"] ?? null);
            yield "
      <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>
    </div>
    ";
        }
        // line 21
        yield "    <div class=\"panel panel-default\">
      <div class=\"panel-heading\">
        <h3 class=\"panel-title\"><i class=\"fa fa-pencil\"></i> ";
        // line 23
        yield ($context["text_form"] ?? null);
        yield "</h3>
      </div>
      <div class=\"panel-body\">
        <form action=\"";
        // line 26
        yield ($context["action"] ?? null);
        yield "\" method=\"post\" enctype=\"multipart/form-data\" class=\"form-horizontal\" id=\"form-tax-class\">
          <fieldset>
            <legend>";
        // line 28
        yield ($context["text_tax_class"] ?? null);
        yield "</legend>
            <div class=\"form-group required\">
              <label class=\"col-sm-2 control-label\" for=\"input-title\">";
        // line 30
        yield ($context["entry_title"] ?? null);
        yield "</label>
              <div class=\"col-sm-10\">
                <input type=\"text\" name=\"title\" value=\"";
        // line 32
        yield ($context["title"] ?? null);
        yield "\" placeholder=\"";
        yield ($context["entry_title"] ?? null);
        yield "\" id=\"input-title\" class=\"form-control\" />
                ";
        // line 33
        if ((($tmp = ($context["error_title"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 34
            yield "                <div class=\"text-danger\">";
            yield ($context["error_title"] ?? null);
            yield "</div>
                ";
        }
        // line 35
        yield " </div>
            </div>
            <div class=\"form-group required\">
              <label class=\"col-sm-2 control-label\" for=\"input-description\">";
        // line 38
        yield ($context["entry_description"] ?? null);
        yield "</label>
              <div class=\"col-sm-10\">
                <input type=\"text\" name=\"description\" value=\"";
        // line 40
        yield ($context["description"] ?? null);
        yield "\" placeholder=\"";
        yield ($context["entry_description"] ?? null);
        yield "\" id=\"input-description\" class=\"form-control\" />
                ";
        // line 41
        if ((($tmp = ($context["error_description"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 42
            yield "                <div class=\"text-danger\">";
            yield ($context["error_description"] ?? null);
            yield "</div>
                ";
        }
        // line 43
        yield " </div>
            </div>
          </fieldset>
          <fieldset>
            <legend>";
        // line 47
        yield ($context["text_tax_rate"] ?? null);
        yield "</legend>
            <table id=\"tax-rule\" class=\"table table-striped table-bordered table-hover\">
              <thead>
                <tr>
                  <td class=\"text-left\">";
        // line 51
        yield ($context["entry_rate"] ?? null);
        yield "</td>
                  <td class=\"text-left\">";
        // line 52
        yield ($context["entry_based"] ?? null);
        yield "</td>
                  <td class=\"text-left\">";
        // line 53
        yield ($context["entry_priority"] ?? null);
        yield "</td>
                  <td></td>
                </tr>
              </thead>
              <tbody>
              
              ";
        // line 59
        $context["tax_rule_row"] = 0;
        // line 60
        yield "              ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["tax_rules"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["tax_rule"]) {
            // line 61
            yield "              <tr id=\"tax-rule-row";
            yield ($context["tax_rule_row"] ?? null);
            yield "\">
                <td class=\"text-left\"><select name=\"tax_rule[";
            // line 62
            yield ($context["tax_rule_row"] ?? null);
            yield "][tax_rate_id]\" class=\"form-control\">
                    ";
            // line 63
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["tax_rates"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["tax_rate"]) {
                // line 64
                yield "                    ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["tax_rate"], "tax_rate_id", [], "any", false, false, false, 64) == CoreExtension::getAttribute($this->env, $this->source, $context["tax_rule"], "tax_rate_id", [], "any", false, false, false, 64))) {
                    // line 65
                    yield "                    <option value=\"";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tax_rate"], "tax_rate_id", [], "any", false, false, false, 65);
                    yield "\" selected=\"selected\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tax_rate"], "name", [], "any", false, false, false, 65);
                    yield "</option>
                    ";
                } else {
                    // line 67
                    yield "                    <option value=\"";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tax_rate"], "tax_rate_id", [], "any", false, false, false, 67);
                    yield "\">";
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["tax_rate"], "name", [], "any", false, false, false, 67);
                    yield "</option>
                    ";
                }
                // line 69
                yield "                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['tax_rate'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 70
            yield "                  </select></td>
                <td class=\"text-left\"><select name=\"tax_rule[";
            // line 71
            yield ($context["tax_rule_row"] ?? null);
            yield "][based]\" class=\"form-control\">
                    ";
            // line 72
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["tax_rule"], "based", [], "any", false, false, false, 72) == "shipping")) {
                // line 73
                yield "                    <option value=\"shipping\" selected=\"selected\">";
                yield ($context["text_shipping"] ?? null);
                yield "</option>
                    ";
            } else {
                // line 75
                yield "                    <option value=\"shipping\">";
                yield ($context["text_shipping"] ?? null);
                yield "</option>
                    ";
            }
            // line 77
            yield "                     ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["tax_rule"], "based", [], "any", false, false, false, 77) == "payment")) {
                // line 78
                yield "                    <option value=\"payment\" selected=\"selected\">";
                yield ($context["text_payment"] ?? null);
                yield "</option>
                    ";
            } else {
                // line 80
                yield "                    <option value=\"payment\">";
                yield ($context["text_payment"] ?? null);
                yield "</option>
                    ";
            }
            // line 82
            yield "                    ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["tax_rule"], "based", [], "any", false, false, false, 82) == "store")) {
                // line 83
                yield "                    <option value=\"store\" selected=\"selected\">";
                yield ($context["text_store"] ?? null);
                yield "</option>
                    ";
            } else {
                // line 85
                yield "                    <option value=\"store\">";
                yield ($context["text_store"] ?? null);
                yield "</option>
                    ";
            }
            // line 87
            yield "                  </select></td>
                <td class=\"text-left\"><input type=\"text\" name=\"tax_rule[";
            // line 88
            yield ($context["tax_rule_row"] ?? null);
            yield "][priority]\" value=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["tax_rule"], "priority", [], "any", false, false, false, 88);
            yield "\" placeholder=\"";
            yield ($context["entry_priority"] ?? null);
            yield "\" class=\"form-control\" /></td>
                <td class=\"text-left\"><button type=\"button\" onclick=\"\$('#tax-rule-row";
            // line 89
            yield ($context["tax_rule_row"] ?? null);
            yield "').remove();\" data-toggle=\"tooltip\" title=\"";
            yield ($context["button_remove"] ?? null);
            yield "\" class=\"btn btn-danger\"><i class=\"fa fa-minus-circle\"></i></button></td>
              </tr>
              ";
            // line 91
            $context["tax_rule_row"] = (($context["tax_rule_row"] ?? null) + 1);
            // line 92
            yield "              ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tax_rule'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 93
        yield "                </tbody>
              
              <tfoot>
                <tr>
                  <td colspan=\"3\"></td>
                  <td class=\"text-left\"><button type=\"button\" onclick=\"addRule();\" data-toggle=\"tooltip\" title=\"";
        // line 98
        yield ($context["button_rule_add"] ?? null);
        yield "\" class=\"btn btn-primary\"><i class=\"fa fa-plus-circle\"></i></button></td>
                </tr>
              </tfoot>
\t      
            </table>
          </fieldset>
        </form>
      </div>
    </div>
  </div>
  <script type=\"text/javascript\"><!--
var tax_rule_row = ";
        // line 109
        yield ($context["tax_rule_row"] ?? null);
        yield ";

function addRule() {
\thtml  = '<tr id=\"tax-rule-row' + tax_rule_row + '\">';
\thtml += '  <td class=\"text-left\"><select name=\"tax_rule[' + tax_rule_row + '][tax_rate_id]\" class=\"form-control\">';
    ";
        // line 114
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["tax_rates"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["tax_rate"]) {
            // line 115
            yield "    html += '    <option value=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["tax_rate"], "tax_rate_id", [], "any", false, false, false, 115);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tax_rate"], "name", [], "any", false, false, false, 115), "js");
            yield "</option>';
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tax_rate'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 117
        yield "    html += '  </select></td>';
\thtml += '  <td class=\"text-left\"><select name=\"tax_rule[' + tax_rule_row + '][based]\" class=\"form-control\">';
    html += '    <option value=\"shipping\">";
        // line 119
        yield ($context["text_shipping"] ?? null);
        yield "</option>';
    html += '    <option value=\"payment\">";
        // line 120
        yield ($context["text_payment"] ?? null);
        yield "</option>';
    html += '    <option value=\"store\">";
        // line 121
        yield ($context["text_store"] ?? null);
        yield "</option>';
    html += '  </select></td>';
\thtml += '  <td class=\"text-left\"><input type=\"text\" name=\"tax_rule[' + tax_rule_row + '][priority]\" value=\"\" placeholder=\"";
        // line 123
        yield ($context["entry_priority"] ?? null);
        yield "\" class=\"form-control\" /></td>';
\thtml += '  <td class=\"text-left\"><button type=\"button\" onclick=\"\$(\\'#tax-rule-row' + tax_rule_row + '\\').remove();\" data-toggle=\"tooltip\" title=\"";
        // line 124
        yield ($context["button_remove"] ?? null);
        yield "\" class=\"btn btn-danger\"><i class=\"fa fa-minus-circle\"></i></button></td>';
\thtml += '</tr>';
\t
\t\$('#tax-rule tbody').append(html);
\t
\ttax_rule_row++;
}
//--></script></div>
";
        // line 132
        yield ($context["footer"] ?? null);
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "localisation/tax_class_form.twig";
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
        return array (  387 => 132,  376 => 124,  372 => 123,  367 => 121,  363 => 120,  359 => 119,  355 => 117,  344 => 115,  340 => 114,  332 => 109,  318 => 98,  311 => 93,  305 => 92,  303 => 91,  296 => 89,  288 => 88,  285 => 87,  279 => 85,  273 => 83,  270 => 82,  264 => 80,  258 => 78,  255 => 77,  249 => 75,  243 => 73,  241 => 72,  237 => 71,  234 => 70,  228 => 69,  220 => 67,  212 => 65,  209 => 64,  205 => 63,  201 => 62,  196 => 61,  191 => 60,  189 => 59,  180 => 53,  176 => 52,  172 => 51,  165 => 47,  159 => 43,  153 => 42,  151 => 41,  145 => 40,  140 => 38,  135 => 35,  129 => 34,  127 => 33,  121 => 32,  116 => 30,  111 => 28,  106 => 26,  100 => 23,  96 => 21,  88 => 17,  86 => 16,  81 => 13,  70 => 11,  66 => 10,  61 => 8,  55 => 7,  51 => 6,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "localisation/tax_class_form.twig", "");
    }
}
