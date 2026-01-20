unit Unit11;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs,
  FMX.Controls.Presentation, FMX.StdCtrls, FMX.Edit;

type
  TForm11 = class(TForm)
    Label1: TLabel;
    Label2: TLabel;
    Label3: TLabel;
    edtNCompleto: TEdit;
    edtCodigo: TEdit;
    edtCripto1: TEdit;
    edtCripto2: TEdit;
    btnCripto1: TButton;
    btnCripto2: TButton;
    btnExecutar: TButton;
    Panel: TPanel;
    lbNome: TLabel;
    lbPreNome: TLabel;
    lbSobrenome: TLabel;
    lbCaracteres: TLabel;
    lbNLista: TLabel;
    lbNInvertido: TLabel;
    Panel1: TPanel;
    btnNovo: TButton;
    btnSair: TButton;
    btnVer: TButton;
    procedure btnCripto1Click(Sender: TObject);
    procedure btnCripto2Click(Sender: TObject);
    procedure btnExecutarClick(Sender: TObject);
    procedure btnVerMouseDown(Sender: TObject; Button: TMouseButton;
      Shift: TShiftState; X, Y: Single);
    procedure btnVerMouseUp(Sender: TObject; Button: TMouseButton;
      Shift: TShiftState; X, Y: Single);
    procedure btnNovoClick(Sender: TObject);
    procedure btnSairClick(Sender: TObject);
  private

  public

  end;

var
  Form11: TForm11;

implementation

{$R *.fmx}

procedure TForm11.btnCripto1Click(Sender: TObject);
Var      Texto : String;
         I     : ShortInt;
Begin

         Texto := edtNCompleto.Text;


         For I := 1 To Length (Texto) Do
             Begin
                Case Texto[I] Of
                  'J': Texto[I] := 'A'; 'A': Texto[I] := 'J';
                  'M': Texto[I] := 'E'; 'E': Texto[I] := 'M';
                  'L': Texto[I] := 'I'; 'I': Texto[I] := 'L';
                  'N': Texto[I] := 'O'; 'O': Texto[I] := 'N';
                  'P': Texto[I] := 'U'; 'U': Texto[I] := 'P';
                  'T': Texto[I] := 'Y'; 'Y': Texto[I] := 'T';
                  'Z': Texto[I] := 'W'; 'W': Texto[I] := 'Z';
                  ' ': Texto[I] := 'G'; 'G': Texto[I] := ' ';
                  'F': Texto[I] := '#'; '#': Texto[I] := 'F';
                  'D': Texto[I] := '1'; '1': Texto[I] := 'D';
                  'C': Texto[I] := '%'; '%': Texto[I] := 'C';
                  'B': Texto[I] := '2'; '2': Texto[I] := 'B';
                  'K': Texto[I] := '*'; '*': Texto[I] := 'K';
                  'Q': Texto[I] := '5'; '5': Texto[I] := 'Q';
                  'R': Texto[I] := 'Ç'; 'Ç': Texto[I] := 'R';
                  'S': Texto[I] := '&'; '&': Texto[I] := 'S';
                  'V': Texto[I] := '7'; '7': Texto[I] := 'V';
                  'X': Texto[I] := '<'; '<': Texto[I] := 'X';
                End;
             End;
         edtCripto1.Text := Texto;

end;

procedure TForm11.btnCripto2Click(Sender: TObject);
  Const     Trocas: array[0..17] of string =
          ('JA', 'ME', 'LI', 'NO', 'PU', 'TY', 'ZW', 'G ', 'F#', 'D1',
'C%', 'B2', 'K*', 'Q5', 'RÇ', 'S&', 'V7', 'X<');
// Variaveis
Var       Texto: String;
          I, J: Integer;
begin
          Texto := edtNCompleto.Text;

          For I := 1 To Length(Texto) Do
              Begin
                For J := 0 to High(Trocas) Do
                    Begin
                      If Texto[I] = Trocas[J][1]
                         Then Texto[I] := Trocas[J][2]
                         Else If Texto[I] = Trocas[J][2]
                                 Then Texto[I] := Trocas[J][1];
                    end;
              end;
          edtCripto2.Text := Texto;

end;


procedure TForm11.btnExecutarClick(Sender: TObject);

  Var       Texto, Nome, PreNome, Sobrenome : String;
          QtdeCarac, PosEspIni, PosEspFim : ShortInt;
          I : ShortInt;
begin

          Texto := edtNCompleto.Text;


          If Texto = '' //Vazia
             Then Begin
                    ShowMessage ('Digite algo, por favor!');
                    Exit;
                  End;


         QtdeCarac := Length(Texto);
         lbCaracteres.Text := IntToStr (QtdeCarac) + ' Caracteres';


         For I:= 1 To QtdeCarac Do
             If Texto[I] = ' ' Then Break;
         PosEspIni := I;
         Nome := Copy (Texto, 1, I-1);
         lbNome.Text := Nome;


         For I := QtdeCarac DownTo 1 Do
             If Texto[I] = ' ' Then Break;
         PosEspFim := I;
         Sobrenome := Copy (Texto, I+1, QtdeCarac - I+1);
         lbSobrenome.Text := Sobrenome;


         lbPreNome.Text :=  Copy (Texto,
                                  PosEspIni+1,
                                  PosEspFim - (PosEspIni+1));


         lbNInvertido.Text := '';
         For I := QtdeCarac Downto 1 Do
           lbNInvertido.Text := lbNInvertido.Text + Texto[I];

         // Nome para Lista
         lbNLista.Text :=  lbSobrenome.Text + ', '+
                           lbNome.Text + ' ' +
                           lbPreNome.Text;
end;


procedure TForm11.btnNovoClick(Sender: TObject);
begin
          edtNCompleto.Text := ''; // Limpa a caixa do nome
          edtCripto1.Text   := ''; // Limpa a criptografia
          edtCripto2.Text   := ''; // Limpa a criptografia

          // Limpar os Label's de resultados
          lbNome.Text        := '';
          lbPreNome.Text     := '';
          lbSobrenome.Text   := '';
          lbCaracteres.Text := '';
          lbNLista.Text      := '';
          lbNInvertido.Text  := '';

          // Envia a ação para a caixa de Nome
          edtNCompleto.SetFocus;
end;

procedure TForm11.btnSairClick(Sender: TObject);
begin
Application.Terminate;
end;

procedure TForm11.btnVerMouseDown(Sender: TObject; Button: TMouseButton;
  Shift: TShiftState; X, Y: Single);
begin

      edtCodigo.password := false;


end;

procedure TForm11.btnVerMouseUp(Sender: TObject; Button: TMouseButton;
  Shift: TShiftState; X, Y: Single);
begin
          edtCodigo.password := true;
end;

end.
