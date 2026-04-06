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

/* extension/advertise/google_checklist.twig */
class __TwigTemplate_e169c06e3081555ca74e589aa34cd505 extends Template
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
        yield "
";
        // line 2
        yield ($context["column_left"] ?? null);
        yield "
<div id=\"content\">
    <div class=\"page-header\">
        <div class=\"container-fluid\">
            <div class=\"pull-right\">
                <a href=\"";
        // line 7
        yield ($context["text_video_tutorial_url_install"] ?? null);
        yield "\" target=\"_blank\" class=\"btn btn-info\" data-toggle=\"tooltip\" title=\"";
        yield ($context["button_video_tutorial_install"] ?? null);
        yield "\"><i class=\"fa fa-video-camera\"></i></a>
                <a href=\"";
        // line 8
        yield ($context["cancel"] ?? null);
        yield "\" class=\"btn btn-default\" data-toggle=\"tooltip\" title=\"";
        yield ($context["button_cancel"] ?? null);
        yield "\"><i class=\"fa fa-reply\"></i></a>
            </div> 
            <h1>";
        // line 10
        yield ($context["heading_title"] ?? null);
        yield "</h1>
            <ul class=\"breadcrumb\">
                ";
        // line 12
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["breadcrumbs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 13
            yield "                <li><a href=\"";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 13);
            yield "\">";
            yield CoreExtension::getAttribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 13);
            yield "</a></li>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['breadcrumb'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 15
        yield "            </ul>
        </div>
    </div>
    <div class=\"container-fluid\">
        ";
        // line 19
        if ((($tmp = ($context["success"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "            <div class=\"alert alert-success alert-dismissible\" role=\"alert\">
                <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"";
            // line 21
            yield ($context["text_close"] ?? null);
            yield "\"><span aria-hidden=\"true\"><i class=\"fa fa-close\"></i></span></button>
                <i class=\"fa fa-check-circle\" aria-hidden=\"true\"></i>&nbsp;";
            // line 22
            yield ($context["success"] ?? null);
            yield "
            </div>
        ";
        }
        // line 25
        yield "        ";
        if ((($tmp = ($context["error"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 26
            yield "            <div class=\"alert alert-danger alert-dismissible\" role=\"alert\">
                <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"";
            // line 27
            yield ($context["text_close"] ?? null);
            yield "\"><span aria-hidden=\"true\"><i class=\"fa fa-close\"></i></span></button>
                <i class=\"fa fa-exclamation-triangle\" aria-hidden=\"true\"></i>&nbsp;";
            // line 28
            yield ($context["error"] ?? null);
            yield "
            </div>
        ";
        }
        // line 31
        yield "        <div class=\"panel panel-default\">
            <div class=\"panel-heading\">
                <h3 class=\"panel-title\"><i class=\"fa fa-list-ol\"></i>&nbsp;<span>";
        // line 33
        yield ($context["text_panel_heading"] ?? null);
        yield "</span></h3>
            </div>
            <div class=\"panel-body\">
                <form action=\"";
        // line 36
        yield ($context["action"] ?? null);
        yield "\" method=\"post\" enctype=\"multipart/form-data\" id=\"form\" class=\"form-horizontal\">
                    <input type=\"hidden\" name=\"advertise_google_checklist_confirmed\" value=\"1\" />

                    <div class=\"alert alert-info\">
                        ";
        // line 40
        yield ($context["text_checklist_intro"] ?? null);
        yield "
                    </div>

                    <div class=\"table-responsive\">
                        <table class=\"table table-bordered table-hover\">
                            <tbody>
                                <tr>
                                    <td class=\"text-center td-pointer\"><input type=\"checkbox\" name=\"acknowledge[0]\" /></td>
                                    <td class=\"text-left\">";
        // line 48
        yield ($context["text_checklist_acknowledge_0"] ?? null);
        yield "</td>
                                </tr>
                                <tr>
                                    <td class=\"text-center td-pointer\"><input type=\"checkbox\" name=\"acknowledge[1]\" /></td>
                                    <td class=\"text-left\">";
        // line 52
        yield ($context["text_checklist_acknowledge_1"] ?? null);
        yield "</td>
                                </tr>
                                <tr>
                                    <td class=\"text-center td-pointer\"><input type=\"checkbox\" name=\"acknowledge[2]\" /></td>
                                    <td class=\"text-left\">";
        // line 56
        yield ($context["text_checklist_acknowledge_2"] ?? null);
        yield "</td>
                                </tr>
                                <tr>
                                    <td class=\"text-center td-pointer\"><input type=\"checkbox\" name=\"acknowledge[3]\" /></td>
                                    <td class=\"text-left\">";
        // line 60
        yield ($context["text_checklist_acknowledge_3"] ?? null);
        yield "</td>
                                </tr>
                                <tr>
                                    <td class=\"text-center td-pointer\"><input type=\"checkbox\" name=\"acknowledge[4]\" /></td>
                                    <td class=\"text-left\">";
        // line 64
        yield ($context["text_checklist_acknowledge_4"] ?? null);
        yield "</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class=\"pull-right\">
                        <button type=\"submit\" class=\"btn btn-primary\">";
        // line 71
        yield ($context["button_proceed"] ?? null);
        yield "</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<style type=\"text/css\">
    .td-pointer {
        cursor: pointer;
    }
</style>
<script type=\"text/javascript\">
(function(\$) {
    \$('input[name^=acknowledge]').change(function(e) {
        \$(this).closest('tr').toggleClass('success', \$(this).is(':checked'));

        \$('button[type=\"submit\"]').attr('disabled', \$('input[name^=acknowledge]:not(:checked)').length > 0);
    }).trigger('change');

    \$('input[name^=acknowledge]').closest('td').click(function(e) {
        if (\$(e.target).is('input')) {
            return;
        }

        var checkbox = \$(this).find('input[name^=acknowledge]').first();

        \$(checkbox).prop('checked', !\$(checkbox).prop('checked')).trigger('change');
    });
})(jQuery);
</script>
";
        // line 102
        yield ($context["footer"] ?? null);
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "extension/advertise/google_checklist.twig";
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
        return array (  224 => 102,  190 => 71,  180 => 64,  173 => 60,  166 => 56,  159 => 52,  152 => 48,  141 => 40,  134 => 36,  128 => 33,  124 => 31,  118 => 28,  114 => 27,  111 => 26,  108 => 25,  102 => 22,  98 => 21,  95 => 20,  93 => 19,  87 => 15,  76 => 13,  72 => 12,  67 => 10,  60 => 8,  54 => 7,  46 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "extension/advertise/google_checklist.twig", "");
    }
}
