unit Unit1;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.Memo.Types,
  FMX.Menus, FMX.ScrollBox, FMX.Memo, FMX.Controls.Presentation, FMX.StdCtrls;

type
  ToqIrPara = class(TForm)
    Panel1: TPanel;
    txtArquivo: TMemo;
    mPrincipal: TMainMenu;
    pmTexto: TPopupMenu;
    odAbrir: TOpenDialog;
    sdSalvar: TSaveDialog;
    opLimpar: TMenuItem;
    MenuItem3: TMenuItem;
    opColar: TMenuItem;
    oqArquivo: TMenuItem;
    oqEditar: TMenuItem;
    oqFormatar: TMenuItem;
    oqExibir: TMenuItem;
    oqAjuda: TMenuItem;
    oqNovo: TMenuItem;
    oqNovaJanela: TMenuItem;
    oqAbrir: TMenuItem;
    oqSalvar: TMenuItem;
    oqSalvarComo: TMenuItem;
    MenuItem7: TMenuItem;
    oqConfigurar: TMenuItem;
    oqImprimir: TMenuItem;
    MenuItem1: TMenuItem;
    oqSair: TMenuItem;
    oqDesfazer: TMenuItem;
    MenuItem4: TMenuItem;
    oqRecortar: TMenuItem;
    oqCopiar: TMenuItem;
    oqColar: TMenuItem;
    oqExcluir: TMenuItem;
    MenuItem10: TMenuItem;
    oqBing: TMenuItem;
    oqLocalizar: TMenuItem;
    oqLocalizarProx: TMenuItem;
    oqLocalizarAnte: TMenuItem;
    oqSubstituir: TMenuItem;
    oqIrPara: TMenuItem;
    MenuItem17: TMenuItem;
    oqSelecionarTudo: TMenuItem;
    oqHora: TMenuItem;
    oqQuebraLinha: TMenuItem;
    oqFonte: TMenuItem;
    oqZoom: TMenuItem;
    oqBarraStatus: TMenuItem;
    oqAumentar: TMenuItem;
    oqReduzir: TMenuItem;
    oqRestaurar: TMenuItem;
    oqExibirA: TMenuItem;
    oqFeedback: TMenuItem;
    oqSobre: TMenuItem;
    procedure opLimparClick(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  oqIrPara: ToqIrPara;

implementation

{$R *.fmx}

procedure ToqIrPara.opLimparClick(Sender: TObject);
begin
       txtArquivo.Lines.Clear;
end;

end.
