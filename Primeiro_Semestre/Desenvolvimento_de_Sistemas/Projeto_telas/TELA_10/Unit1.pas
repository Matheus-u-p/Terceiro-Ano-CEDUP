unit Unit1;

interface

uses
  System.SysUtils, System.Types, System.UITypes, System.Classes, System.Variants,
  FMX.Types, FMX.Controls, FMX.Forms, FMX.Graphics, FMX.Dialogs, FMX.StdCtrls,
  FMX.Edit, FMX.Controls.Presentation, FMX.ListBox;

type
  TForm1 = class(TForm)
    GroupBox1: TGroupBox;
    btnincluir: TButton;
    btnexcluir: TButton;
    btnalterar: TButton;
    btncancelar: TButton;
    btnpesquisar: TButton;
    Panel1: TPanel;
    Label2: TLabel;
    Label4: TLabel;
    txtcodigo: TEdit;
    Label3: TLabel;
    Label8: TLabel;
    Label9: TLabel;
    Label10: TLabel;
    Label13: TLabel;
    Label5: TLabel;
    comboestado: TComboBox;
    ListBoxItem1: TListBoxItem;
    Label6: TLabel;
    txtobservacoes: TEdit;
    Edit1: TEdit;
    Edit2: TEdit;
    Edit3: TEdit;
    Edit4: TEdit;
    Edit5: TEdit;
    Edit6: TEdit;
  private
    { Private declarations }
  public
    { Public declarations }
  end;

var
  Form1: TForm1;

implementation

{$R *.fmx}

end.
