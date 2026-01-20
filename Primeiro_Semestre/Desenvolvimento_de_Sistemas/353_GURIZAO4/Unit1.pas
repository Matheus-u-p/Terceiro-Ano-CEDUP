unit Unit1;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.StdCtrls,
  FMX.Edit, FMX.Controls.Presentation;

type
  TForm1 = class(TForm)
    Label1: TLabel;
    edtNome: TEdit;
    Label2: TLabel;
    Label3: TLabel;
    Label4: TLabel;
    Label5: TLabel;
    edtANasc: TEdit;
    edtQFil: TEdit;
    edtSalario: TEdit;
    btnCalcular: TButton;
    btnTela02: TButton;
    btnTela03: TButton;
    btnSair: TButton;
    Panel1: TPanel;
    lbDescricao: TLabel;
    Panel2: TPanel;
    procedure btnCalcularClick(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  Form1: TForm1;

implementation

{$R *.fmx}

procedure TForm1.btnCalcularClick(Sender: TObject);

  var Sal, SalFinal : Real;
      Filhos, Idade : ShortInt;

begin

if(edtNome.Text    = '') or (edtANasc.Text = '') or
  (edtSalario.Text = '') or (edtQFil.Text =  '')
  then begin
    ShowMessage ('Faltam Dados!');
    Exit;
  end;

   Sal := StrToFloat (edtSalario.Text);
   Filhos := StrToInt (edtQFil.Text);
   Idade := 2025 - StrToInt (edtANasc.Text);

   //SalFinal := Sal + (65 * Filhos);

   SalFinal := Sal + (65 * StrToInt (edtQFil.Text));

   lbDescricao.Text := 'Olá ' + edtNome.Text +
                       ', você tem '+IntToStr (Idade)+' anos.' + CHR(13)+
                       'Seu salário é de: R$ '+edtSalario.Text+ CHR(13)+
                       'Você tem '+ edtQFil.Text+ ' Filhos'+ CHR(13)+
                       'Seu salário com abono família será R$ '+
                       FloatToStr (SalFinal);

end;

end.


