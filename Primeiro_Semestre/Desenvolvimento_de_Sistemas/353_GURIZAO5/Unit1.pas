unit Unit1;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.ListBox,
  FMX.Layouts, FMX.Controls.Presentation, FMX.StdCtrls, FMX.Memo.Types,
  FMX.ScrollBox, FMX.Memo, FMX.Edit;

type
  TForm1 = class(TForm)
    Label1: TLabel;
    cbLista: TComboBox;
    lbLista: TListBox;
    btnItens: TButton;
    edtTexto1: TEdit;
    edtTexto2: TEdit;
    Label2: TLabel;
    Label3: TLabel;
    edtPIns: TEdit;
    Label4: TLabel;
    btnAdd: TButton;
    btnInserir: TButton;
    btnDelete: TButton;
    btnApagarTodos: TButton;
    btnAbrir: TButton;
    btnSalvar: TButton;
    odCarregar: TOpenDialog;
    sdSalvar: TSaveDialog;
    Memo1: TMemo;
    ListBoxItem7: TListBoxItem;
    ListBoxItem8: TListBoxItem;
    ListBoxItem9: TListBoxItem;
    ListBoxItem10: TListBoxItem;
    ListBoxItem11: TListBoxItem;
    ListBoxItem12: TListBoxItem;
    procedure btnAbrirClick(Sender: TObject);
    procedure btnSalvarClick(Sender: TObject);
    procedure btnApagarTodosClick(Sender: TObject);
    procedure btnDeleteClick(Sender: TObject);
    procedure btnItensClick(Sender: TObject);
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  Form1: TForm1;

implementation

{$R *.fmx}

procedure TForm1.btnAbrirClick(Sender: TObject);
begin

      if odCarregar.Execute
      then   begin
                  lbLista.Items.LoadFromFile (odCarregar.Filename);
                  ShowMessage('Lista carregada com sucesso!');

             end;




end;

procedure TForm1.btnApagarTodosClick(Sender: TObject);
begin

    cbLista.Items.Clear;

    lbLista.Items.Clear;

    Memo1.Lines.Clear;
    end;

procedure TForm1.btnDeleteClick(Sender: TObject);
var Indice: Integer;
begin
         if lbLista.ItemIndex = -1
         then begin
              ShowMessage ('Escolha ao menos um item!');
              Exit;
              end;

         Indice := lbLista.ItemIndex;
         lbLista.Items.Delete(Indice);

end;

procedure TForm1.btnItensClick(Sender: TObject);
var     Item : Integer;
        Texto : String;
begin
         Item := lbLista.ItemIndex + 1;
         ShowMessage ('Item '+IntToStr (Item)+' Selecionado');

         Texto := lbLista.Items.Strings[lbLista.ItemIndex];
         ShowMessage ('Voce Escolheu '+Texto);
end;

procedure TForm1.btnSalvarClick(Sender: TObject);
begin

      if sdSalvar.Execute
      then   begin
                  lbLista.Items.SaveToFile (sdSalvar.Filename) ;
                  ShowMessage('Lista carregada com sucesso!');

             end;
end;

end.
