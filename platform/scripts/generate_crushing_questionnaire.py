"""Generate AMIS's fillable crushing and screening questionnaire.

Requires reportlab. Run: python scripts/generate_crushing_questionnaire.py
"""

from pathlib import Path

from reportlab.lib import colors
from reportlab.lib.pagesizes import A4
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.pdfgen import canvas


ROOT = Path(__file__).resolve().parents[1]
OUTPUT = ROOT / "public" / "formularios" / "questionario-britagem-crivagem-amis.pdf"
WIDTH, HEIGHT = A4
MARGIN = 42
NAVY = colors.HexColor("#1A3A5C")
GOLD = colors.HexColor("#C9922A")
GRAY = colors.HexColor("#536477")
LIGHT = colors.HexColor("#D8E0E8")

for font_path in (
    Path("C:/Windows/Fonts/arial.ttf"),
    Path("/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf"),
):
    if font_path.exists():
        pdfmetrics.registerFont(TTFont("AMIS", str(font_path)))
        break
else:
    raise RuntimeError("A Unicode TTF font is required to generate the PDF")


def label(pdf, x, y, value, size=9, color=NAVY):
    pdf.setFont("AMIS", size)
    pdf.setFillColor(color)
    pdf.drawString(x, y, value)


def page(pdf, number, section):
    pdf.setFillColor(NAVY)
    pdf.rect(0, HEIGHT - 90, WIDTH, 90, fill=1, stroke=0)
    label(pdf, MARGIN, HEIGHT - 39, "AMIS  |  Consultoria Mineira", 16, colors.white)
    label(pdf, MARGIN, HEIGHT - 63, "Questionário técnico: britagem e crivagem", 10, colors.white)
    label(pdf, MARGIN, HEIGHT - 114, section, 14)
    pdf.setStrokeColor(LIGHT)
    pdf.line(MARGIN, 47, WIDTH - MARGIN, 47)
    label(pdf, MARGIN, 33, "info@amis.ao  •  Luanda, Angola", 8, GRAY)
    label(pdf, WIDTH - MARGIN - 37, 33, f"{number} / 4", 8, GRAY)
    return HEIGHT - 141


def field(pdf, x, y, width, title, name, height=25, multiline=False):
    label(pdf, x, y, title)
    top = y - 8
    pdf.acroForm.textfield(
        name=name,
        tooltip=title,
        x=x,
        y=top - height,
        width=width,
        height=height,
        fontName="Helvetica",
        fontSize=10,
        textColor=NAVY,
        borderColor=LIGHT,
        fillColor=colors.white,
        borderWidth=0.8,
        forceBorder=True,
        fieldFlags="multiline" if multiline else "",
    )
    return top - height - 19


def row(pdf, y, items):
    gap = 12
    width = (WIDTH - 2 * MARGIN - gap * (len(items) - 1)) / len(items)
    for i, (title, name) in enumerate(items):
        field(pdf, MARGIN + i * (width + gap), y, width, title, name)
    return y - 52


def checks(pdf, y, title, options, columns=2):
    label(pdf, MARGIN, y, title)
    y -= 21
    width = (WIDTH - 2 * MARGIN) / columns
    for index, (name, title) in enumerate(options):
        x = MARGIN + (index % columns) * width
        yy = y - (index // columns) * 22
        pdf.acroForm.checkbox(
            name=name,
            tooltip=title,
            x=x,
            y=yy - 2,
            size=12,
            buttonStyle="check",
            borderColor=LIGHT,
            fillColor=colors.white,
            textColor=NAVY,
            forceBorder=True,
        )
        label(pdf, x + 18, yy, title, 8.5, GRAY)
    return y - ((len(options) + columns - 1) // columns) * 22 - 15


def note(pdf, y, lines):
    for line in lines:
        label(pdf, MARGIN, y, line, 8.5, GRAY)
        y -= 14
    return y - 9


OUTPUT.parent.mkdir(parents=True, exist_ok=True)
pdf = canvas.Canvas(str(OUTPUT), pagesize=A4, pageCompression=1)
pdf.setTitle("AMIS - Questionário técnico de britagem e crivagem")
pdf.setAuthor("AMIS - Angola Mining Innovation & Solutions")

y = page(pdf, 1, "1. Empresa e objetivo do projeto")
y = note(pdf, y, [
    "Preencha os dados que conhece. Os campos em branco serão esclarecidos pela equipa AMIS.",
    "Este questionário é indicado para projetos de britagem e crivagem, após o primeiro contacto.",
])
y = row(pdf, y, [("Organização", "organizacao"), ("Pessoa de contacto", "pessoa_contacto")])
y = row(pdf, y, [("Email", "email"), ("Telefone", "telefone")])
y = row(pdf, y, [("Localização da empresa", "local_empresa"), ("Local de implantação", "local_projeto")])
y = checks(pdf, y, "Tipo de projeto (assinale o aplicável)", [
    ("projeto_novo", "Novo projeto"),
    ("projeto_expansao", "Expansão da produção"),
    ("projeto_reconstrucao", "Modernização / reconstrução"),
])
y = checks(pdf, y, "Apoio pretendido", [
    ("apoio_consultoria", "Consultoria técnica"),
    ("apoio_projeto", "Projeto técnico"),
    ("apoio_equipamento", "Seleção / aquisição de equipamento"),
    ("apoio_manutencao", "Manutenção / peças"),
    ("apoio_construcao", "Construção / instalação"),
    ("apoio_outro", "Outro"),
])
y = checks(pdf, y, "Fase atual", [
    ("fase_estudo", "Estudo inicial"),
    ("fase_projeto", "Projeto"),
    ("fase_construcao", "Construção"),
    ("fase_operacao", "Operação"),
])
y = field(pdf, MARGIN, y, WIDTH - 2 * MARGIN, "Objetivo e problema a resolver", "objetivo", 59, True)
pdf.showPage()

y = page(pdf, 2, "2. Material de alimentação")
y = row(pdf, y, [("Material / minério / rocha", "material"), ("Origem do material", "origem_material")])
y = row(pdf, y, [("Granulometria máxima de entrada (mm)", "granulometria_entrada"), ("Humidade estimada (%)", "humidade")])
y = row(pdf, y, [("Densidade aparente (t/m³)", "densidade_aparente"), ("Densidade do sólido (t/m³)", "densidade_solido")])
y = row(pdf, y, [("Abrasividade / ensaio disponível", "abrasividade"), ("Dureza / resistência / ensaio", "dureza")])
y = row(pdf, y, [("Teor de argilas e finos (%)", "argilas_finos"), ("Variabilidade do material", "variabilidade")])
y = field(pdf, MARGIN, y, WIDTH - 2 * MARGIN,
          "Distribuição granulométrica da alimentação (frações e %)", "distribuicao_alimentacao", 88, True)
y = field(pdf, MARGIN, y, WIDTH - 2 * MARGIN,
          "Ensaios, relatórios, fotografias ou dados disponíveis", "dados_disponiveis", 65, True)
y = note(pdf, y, ["Se não houver análises disponíveis, indique 'não medido'. Não estime valores sem os identificar como estimativas."])
pdf.showPage()

y = page(pdf, 3, "3. Produto final e capacidade")
y = field(pdf, MARGIN, y, WIDTH - 2 * MARGIN,
          "Frações pretendidas no produto final (mm e %, se conhecido)", "fracoes_produto", 70, True)
y = row(pdf, y, [("Fração prioritária", "fracao_prioritaria"), ("Capacidade requerida (t/h)", "capacidade_t_h")])
y = field(pdf, MARGIN, y, WIDTH - 2 * MARGIN,
          "Requisitos de qualidade e recuperação", "qualidade_produto", 52, True)
y = row(pdf, y, [("Dias de operação por ano", "dias_ano"), ("Turnos por dia", "turnos_dia")])
y = row(pdf, y, [("Horas por turno", "horas_turno"), ("Produção anual pretendida (t/ano)", "producao_anual")])
y = note(pdf, y, [
    "Disponibilidade técnica e utilização devem refletir a operação real. Indique valores medidos se existirem.",
    "Nenhum valor de funcionamento é assumido automaticamente.",
])
y = row(pdf, y, [("Disponibilidade técnica Av (0–1)", "disponibilidade"),
                 ("Fator de utilização Fu (0–1)", "utilizacao")])
y = checks(pdf, y, "Configuração desejada", [
    ("config_fixa", "Fixa"), ("config_movel", "Móvel"),
    ("config_semimovel", "Semimóvel"), ("config_indefinida", "A definir"),
])
pdf.showPage()

y = page(pdf, 4, "4. Instalação, ambiente e requisitos especiais")
y = checks(pdf, y, "Necessidades do sistema", [
    ("poeiras", "Supressão de poeiras"),
    ("automacao", "Automação"),
    ("estruturas", "Estruturas metálicas"),
    ("sobresselentes", "Peças sobresselentes"),
])
y = row(pdf, y, [("Grau de automação pretendido", "grau_automacao"),
                 ("Reserva de peças pretendida", "reserva_pecas")])
y = row(pdf, y, [("Fonte de energia disponível", "energia"),
                 ("Tensão / frequência reais", "tensao_frequencia")])
y = row(pdf, y, [("Clima / temperatura extrema", "clima_temperatura"),
                 ("Água disponível / restrições", "agua")])
y = field(pdf, MARGIN, y, WIDTH - 2 * MARGIN,
          "Condições do local, acesso, ambiente e segurança", "condicoes_local", 54, True)
y = field(pdf, MARGIN, y, WIDTH - 2 * MARGIN,
          "Equipamentos existentes, manutenção ou substituição pretendida", "equipamentos_existentes", 54, True)
y = field(pdf, MARGIN, y, WIDTH - 2 * MARGIN,
          "Outros requisitos e prazo pretendido", "outros_requisitos", 54, True)
y = row(pdf, y, [("Data de preenchimento", "data_preenchimento"),
                 ("Nome de quem preencheu", "responsavel_preenchimento")])
y = note(pdf, y, [
    "Guarde o PDF preenchido no seu dispositivo e envie-o para info@amis.ao.",
    "A AMIS confirmará os dados antes de elaborar qualquer proposta técnica ou comercial.",
])
pdf.save()
print(OUTPUT)
