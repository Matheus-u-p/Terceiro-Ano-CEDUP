unit Unit1;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs,
  FMX.Controls.Presentation, FMX.StdCtrls, FMX.Edit;

type
  TForm1 = class(TForm)
    btn1: TButton;
    btn2: TButton;
    btn3: TButton;
    btn4: TButton;
    btn5: TButton;
    btn6: TButton;
    btn7: TButton;
    btn8: TButton;
    btn9: TButton;
    btnresultado: TButton;
    btn0: TButton;
    btnvirgula: TButton;
    btnadicao: TButton;
    btnsubtracao: TButton;
    btnmultiplicacao: TButton;
    btndivisao: TButton;
    CC: TButton;
    Button17: TButton;
    Button18: TButton;
    btnporcen: TButton;
    Button20: TButton;
    Button21: TButton;
    Button22: TButton;
    Label1: TLabel;
    edtNumeros: TEdit;
    btnC: TButton;
    btnCE: TButton;
    btndel: TButton;
    btnMe: TButton;
    btnMa: TButton;
    procedure Button22Click(Sender: TObject);
    procedure Button21Click(Sender: TObject);
    procedure Button20Click(Sender: TObject);
    procedure btn0Click(Sender: TObject);
    procedure btn1Click(Sender: TObject);
    procedure btnCClick(Sender: TObject);
    procedure btnCEClick(Sender: TObject);
    procedure btndelClick(Sender: TObject);
    procedure btnadicaoClick(Sender: TObject);
    procedure btnresultadoClick(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
    NParte1, NParte2, Resultado : Real;
    Operacao : Char;

  end;

var
  Form1: TForm1;

implementation

{$R *.fmx}

uses Unit3, Unit2;

procedure TForm1.btn0Click(Sender: TObject);
begin
      edtNumeros.Text := edtNumeros.Text +
      (Sender as TButton).text;
end;

procedure TForm1.btn1Click(Sender: TObject);
begin
edtNumeros.Text := btn1.text;
end;

procedure TForm1.btnadicaoClick(Sender: TObject);
begin
Var Digito : String;
NParte1 := StrToFloat (edtNumeros.Text);
Digito := (Sender as TButton).Text;
Operacao := Digito[1];
edtNumeros.Text := '';
end;

procedure TForm1.btnCClick(Sender: TObject);
begin
        edtNumeros.Text :='';
end;

procedure TForm1.Button20Click(Sender: TObject);
begin
     Application.Terminate;
end;

procedure TForm1.Button21Click(Sender: TObject);
begin
  Form3.ShowModal;
end;

procedure TForm1.Button22Click(Sender: TObject);
begin
  Form2.ShowModal;
end;

procedure TForm1.btnCEClick(Sender: TObject);
begin
          edtNumeros.Text :='';
          NParte1 := 0;
          NParte2 := 0;
end;

procedure TForm1.btndelClick(Sender: TObject);
begin
var        Texto : String;

Texto := edtNumeros.Text;
Texto := Copy (Texto, 1, Length (Texto)-1);
edtNumeros.Text := Texto;
end;

procedure TForm1.btnresultadoClick(Sender: TObject);
var  ValorAtual : Variant;
     Tipo : Char;

begin
       ValorAtual := StrToFloat (edtNumeros.Text);
       NParte2 := ValorAtual;

       Tipo := Operacao;

       case Tipo of
                '+': Begin Resultado := NParte1 + NParte2; End;
                '-': Begin Resultado := NParte1 - NParte2; End;
                '*': Begin Resultado := NParte1 * NParte2; End;
                '/': Begin Resultado := NParte1 / NParte2; End;
                '%': Begin Resultado := (NParte1*NParte2)/100; End;
       end;

       edtNumeros.Text := FloatToStr (Resultado);
end;

end.
